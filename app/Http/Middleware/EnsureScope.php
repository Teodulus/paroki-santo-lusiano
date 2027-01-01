<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use App\Services\RbacService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureScope
{
    public function __construct(
        private readonly RbacService $rbac,
        private readonly AuditLogService $audit,
    ) {}

    /**
     * Memastikan pengguna memiliki penugasan aktif (role atau permission set)
     * pada cakupan stasi/wilayah/lingkungan/organisasi yang diminta route.
     */
    public function handle(Request $request, Closure $next, string $scopeType, string $routeParam): Response
    {
        $user = $request->user();
        $targetId = $request->route($routeParam);

        if (! $user || ! $user->isActiveAndVerified()) {
            abort(403, 'Akses ditolak.');
        }

        $hasRoleScope = $user->roleAssignments()
            ->where('is_active', true)
            ->get()
            ->contains(fn ($a) => $a->isCurrentlyValid() && $this->rbac->matchesScope($a->scope_type, $a->scope_id, $scopeType, (string) $targetId));

        $hasSetScope = $user->permissionSetAssignments()
            ->where('is_active', true)
            ->get()
            ->contains(fn ($a) => $a->isCurrentlyValid() && $this->rbac->matchesScope($a->scope_type, $a->scope_id, $scopeType, (string) $targetId));

        if (! $hasRoleScope && ! $hasSetScope) {
            $this->audit->record(
                action: 'authz.scope.denied',
                result: 'denied',
                actor: $user,
                reason: 'Akses di luar cakupan wilayah/unit yang ditugaskan.',
                metadata: [
                    'scope_type' => $scopeType,
                    'scope_id' => $targetId,
                    'path' => $request->path(),
                ],
                request: $request,
            );

            abort(403, 'Akses ditolak. Data berada di luar cakupan unit atau wilayah Anda.');
        }

        return $next($request);
    }
}
