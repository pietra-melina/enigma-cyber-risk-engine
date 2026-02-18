<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $response;
        }

        try {
            AuditLog::create([
                'user_id' => optional($request->user())->id,
                'action' => 'http.' . strtolower($request->method()),
                'method' => $request->method(),
                'path' => $request->path(),
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'route' => optional($request->route())->getName(),
                    'status' => $response->getStatusCode(),
                ], JSON_THROW_ON_ERROR),
            ]);
        } catch (\Throwable $e) {
            // Auditing must not break request flow.
        }

        return $response;
    }
}
