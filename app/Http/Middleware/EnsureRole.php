<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isActiveAndVerified()) {
            $this->audit->record(
                action: 'authz.role.denied',
                result: 'denied',
                actor: $user,
                reason: 'Akun tidak terautentikasi atau belum terverifikasi.',
                metadata: ['required_roles' => $roles, 'path' => $request->path()],
                request: $request,
            );
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        $this->audit->record(
            action: 'authz.role.denied',
            result: 'denied',
            actor: $user,
            reason: 'Role pengguna tidak memenuhi syarat.',
            metadata: ['required_roles' => $roles, 'path' => $request->path()],
            request: $request,
        );

        abort(403, 'Akses ditolak. Peran akun Anda tidak memiliki kewenangan untuk halaman ini.');
    }
}
