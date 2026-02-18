<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Attempt;
use App\Models\EncryptedPayload;
use App\Models\RiskEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class AttemptController extends Controller
{
    /**
     * Dashboard principal do utilizador
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total_payloads' => EncryptedPayload::where('user_id', $user->id)->count(),
            'avg_risk_24h' => round((float) RiskEvent::where('created_at', '>=', now()->subHours(24))->avg('risk_score'), 2),
            'attempts_24h' => Attempt::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subHours(24))
                ->count(),
        ];

        $recentRiskEvents = RiskEvent::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $recentPayloads = EncryptedPayload::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $topRiskUsers = RiskEvent::query()
            ->select('users.id', 'users.name', DB::raw('AVG(risk_events.risk_score) as avg_risk'))
            ->join('users', 'users.id', '=', 'risk_events.user_id')
            ->where('risk_events.created_at', '>=', now()->subHours(24))
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('avg_risk')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRiskEvents', 'recentPayloads', 'topRiskUsers'));
    }

    /**
     * Mostrar um caso/enigma específico
     */
    public function show(CaseStudy $caseStudy)
    {
        return view('cases.show', compact('caseStudy'));
    }

    /**
     * Submissão do enigma com avaliação automática
     */
    public function submit(Request $request, CaseStudy $caseStudy)
    {
        $request->validate([
            'answer' => ['required', 'string', 'max:5000']
        ]);

        $submitted = trim($request->input('answer'));
        $isCorrect = false;

        // ==========================
        // AVALIAÇÃO AUTOMÁTICA
        // ==========================

        switch ($caseStudy->answer_type) {

            case 'exact':
                $isCorrect = $submitted === trim($caseStudy->expected_answer);
                break;

            case 'regex':
                $pattern = '/' . $caseStudy->expected_answer . '/i';
                $isCorrect = (bool) preg_match($pattern, $submitted);
                break;

            case 'hash':
                // expected_answer guarda o hash sha256 do valor correto
                $isCorrect = hash('sha256', $submitted) === trim($caseStudy->expected_answer);
                break;
        }

        $score = $isCorrect ? $caseStudy->max_score : 0;

        // ==========================
        // REGISTO DA TENTATIVA
        // ==========================

        $attempt = Attempt::create([
            'user_id'        => $request->user()->id,
            'case_study_id'  => $caseStudy->id,
            'submitted_answer' => $submitted,
            'score'          => $score,
            'is_correct'     => $isCorrect,
            'ip'             => $request->ip(),
            'user_agent'     => substr((string)$request->userAgent(), 0, 255),
        ]);

        // ==========================
        // INTEGRAÇÃO ML (Cyber Risk Prediction)
        // ==========================

        try {
            $userId = $request->user()->id;
            $ip = $request->ip();
            $hour = (int) now()->format('G');
            $isOffHours = ($hour < 7 || $hour > 20) ? 1 : 0;

            $attemptsLast5Min = Attempt::where('user_id', $userId)
                ->where('created_at', '>=', now()->subMinutes(5))->count();

            $failsLast15Min = Attempt::where('user_id', $userId)
                ->where('created_at', '>=', now()->subMinutes(15))
                ->where('is_correct', false)->count();

            $lastAttempts = Attempt::where('user_id', $userId)->latest()->take(5)->get();
            $consecutiveFails = 0;
            foreach ($lastAttempts as $a) { if ($a->is_correct) break; $consecutiveFails++; }

            $distinctIps24h = Attempt::where('user_id', $userId)
                ->where('created_at', '>=', now()->subHours(24))
                ->distinct()->count('ip');

            $isNewIp = Attempt::where('user_id', $userId)
                ->where('ip', $ip)
                ->exists() ? 0 : 1;

            $uaChanges24h = Attempt::where('user_id', $userId)
                ->where('created_at', '>=', now()->subHours(24))
                ->distinct()->count('user_agent');

            $mlUrl = rtrim(env('ML_SERVICE_URL'), '/') . '/cyber-risk-prediction';

            $response = Http::timeout(2)->post($mlUrl, [
                'attempts_last_5min' => $attemptsLast5Min,
                'fails_last_15min' => $failsLast15Min,
                'consecutive_fails' => $consecutiveFails,
                'distinct_ips_24h' => $distinctIps24h,
                'is_new_ip' => $isNewIp,
                'hour' => $hour,
                'is_off_hours' => $isOffHours,
                'user_agent_changes_24h' => max(0, $uaChanges24h - 1),
            ]);

            if ($response->ok()) {
                RiskEvent::create([
                    'user_id'   => $userId,
                    'risk_score'=> $response->json('risk_score', 0),
                    'risk_level'=> $response->json('risk_level', 'low'),
                    'reason'    => $response->json('reason', 'normal'),
                    'ip'        => $ip,
                ]);
            }

        } catch (\Throwable $e) {
            // Falha do ML não deve quebrar o fluxo
        }

        return back()->with(
            'status',
            $isCorrect ? 'Resposta correta ✅' : 'Resposta incorreta ❌'
        );
    }
}
