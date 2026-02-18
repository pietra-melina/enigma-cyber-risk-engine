<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\EncryptedPayload;
use App\Models\RiskEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PayloadController extends Controller
{
    public function index(Request $request): View
    {
        $payloads = EncryptedPayload::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('payloads.index', compact('payloads'));
    }

    public function create(): View
    {
        return view('payloads.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'payload' => ['required', 'string', 'max:50000'],
        ]);

        $user = $request->user();
        $plaintext = $request->input('payload');
        $sha256 = hash('sha256', $plaintext);
        $ciphertext = Crypt::encryptString($plaintext);
        $evidenceId = (string) Str::uuid();
        $ip = $request->ip();
        $userAgent = substr((string) $request->userAgent(), 0, 255);

        EncryptedPayload::create([
            'user_id' => $user->id,
            'evidence_id' => $evidenceId,
            'ciphertext' => $ciphertext,
            'sha256' => $sha256,
            'ip' => $ip,
            'user_agent' => $userAgent,
        ]);

        $risk = $this->predictRisk($user->id, $ip);

        RiskEvent::create([
            'user_id' => $user->id,
            'risk_score' => $risk['risk_score'],
            'risk_level' => $risk['risk_level'],
            'reason' => $risk['reason'],
            'ip' => $ip,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Payload encrypted + risk predicted')
            ->with('evidence_id', $evidenceId)
            ->with('sha256', $sha256);
    }

    public function show(Request $request, string $evidenceId): View
    {
        $payload = EncryptedPayload::query()
            ->where('evidence_id', $evidenceId)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('payloads.show', compact('payload'));
    }

    private function predictRisk(int $userId, ?string $ip): array
    {
        $hour = (int) now()->format('G');
        $isOffHours = ($hour < 7 || $hour > 20) ? 1 : 0;

        $attemptsLast5Min = Attempt::where('user_id', $userId)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->count();
        $payloadsLast5Min = EncryptedPayload::where('user_id', $userId)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->count();

        $failsLast15Min = Attempt::where('user_id', $userId)
            ->where('created_at', '>=', now()->subMinutes(15))
            ->where('is_correct', false)
            ->count();

        $lastAttempts = Attempt::where('user_id', $userId)->latest()->take(5)->get();
        $consecutiveFails = 0;
        foreach ($lastAttempts as $attempt) {
            if ($attempt->is_correct) {
                break;
            }
            $consecutiveFails++;
        }

        $distinctAttemptIps24h = Attempt::where('user_id', $userId)
            ->where('created_at', '>=', now()->subHours(24))
            ->whereNotNull('ip')
            ->distinct()
            ->pluck('ip');
        $distinctPayloadIps24h = EncryptedPayload::where('user_id', $userId)
            ->where('created_at', '>=', now()->subHours(24))
            ->whereNotNull('ip')
            ->distinct()
            ->pluck('ip');
        $distinctIps24h = $distinctAttemptIps24h
            ->merge($distinctPayloadIps24h)
            ->unique()
            ->count();

        $knownIp = false;
        if ($ip !== null) {
            $knownIp = Attempt::where('user_id', $userId)->where('ip', $ip)->exists()
                || EncryptedPayload::where('user_id', $userId)->where('ip', $ip)->exists();
        }
        $isNewIp = $knownIp ? 0 : 1;

        $attemptUa24h = Attempt::where('user_id', $userId)
            ->where('created_at', '>=', now()->subHours(24))
            ->whereNotNull('user_agent')
            ->distinct()
            ->pluck('user_agent');
        $payloadUa24h = EncryptedPayload::where('user_id', $userId)
            ->where('created_at', '>=', now()->subHours(24))
            ->whereNotNull('user_agent')
            ->distinct()
            ->pluck('user_agent');
        $uaChanges24h = max(0, $attemptUa24h->merge($payloadUa24h)->unique()->count() - 1);

        $features = [
            'attempts_last_5min' => $attemptsLast5Min + $payloadsLast5Min,
            'fails_last_15min' => $failsLast15Min,
            'consecutive_fails' => $consecutiveFails,
            'distinct_ips_24h' => $distinctIps24h,
            'is_new_ip' => $isNewIp,
            'hour' => $hour,
            'is_off_hours' => $isOffHours,
            'user_agent_changes_24h' => $uaChanges24h,
        ];

        try {
            $mlUrl = rtrim((string) env('ML_SERVICE_URL'), '/') . '/cyber-risk-prediction';
            $response = Http::timeout(2)->post($mlUrl, $features);

            if ($response->ok()) {
                return [
                    'risk_score' => (float) $response->json('risk_score', 0),
                    'risk_level' => (string) $response->json('risk_level', 'low'),
                    'reason' => (string) $response->json('reason', 'normal'),
                ];
            }
        } catch (\Throwable $e) {
            // fallback below
        }

        return [
            'risk_score' => 0.0,
            'risk_level' => 'low',
            'reason' => 'ml_unavailable',
        ];
    }
}
