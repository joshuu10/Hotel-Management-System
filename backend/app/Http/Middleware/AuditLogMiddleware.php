<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuditLogService;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    public function __construct(protected AuditLogService $auditLogService)
    {
    }

    public function handle(Request $request, Closure $next, string $action): Response
    {
        $response = $next($request);

        if ($response->isSuccessful() && auth()->check()) {
            $this->auditLogService->log(
                $action,
                null,
                null,
                $request->all(),
                "Action: {$action}"
            );
        }

        return $response;
    }
}
