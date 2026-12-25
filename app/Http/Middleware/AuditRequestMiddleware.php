<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuditRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $route = $request->route();
        $routeName = $route?->getName();
        $uri = '/'.ltrim($request->path(), '/');

        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => substr($request->method(), 0, 50),
                'module' => substr($routeName ?: $uri, 0, 100),
                'new_values' => [
                    'method' => $request->method(),
                    'uri' => $uri,
                    'route' => $routeName,
                    'status' => $response->getStatusCode(),
                ],
                'reason' => 'HTTP '.$response->getStatusCode(),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 2000),
                'created_at' => now(),
            ]);
        } catch (Throwable) {
            // Keep application requests available if audit storage is unavailable.
        }

        return $response;
    }
}
