<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function handle(Request $request, Closure $next, string $permission, ?string $scopeType = null, ?string $scopeParam = null): Response
    {
        $user = $request->user();
        $scopeId = $scopeParam ? $request->route($scopeParam) : null;

        if (! $user || ! $user->hasPermission($permission, $scopeType, $scopeId !== null ? (string) $scopeId : null)) {
            $this->audit->record(
                action: 'authz.permission.denied',
                result: 'denied',
                actor: $user,
                reason: 'Izin tidak mencukupi atau di luar cakupan wilayah.',
                metadata: [
                    'permission' => $permission,
                    'scope_type' => $scopeType,
                    'scope_id' => $scopeId,
                    'path' => $request->path(),
                ],
                request: $request,
            );

            abort(403, 'Akses ditolak. Anda tidak memiliki izin atau cakupan unit yang sesuai.');
        }

        return $next($request);
    }
}
