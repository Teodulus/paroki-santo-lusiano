<?php

namespace App\Http\Middleware;

use App\Services\PostgresRlsContextService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPostgresRlsContext
{
    public function __construct(
        private readonly PostgresRlsContextService $rlsContext
    ) {}

    /**
     * Membungkus request di dalam transaksi PostgreSQL yang membawa identitas
     * pengguna Laravel via SET LOCAL (`set_config(..., true)`).
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $this->rlsContext->withUserContext(
            $request->user(),
            fn () => $next($request)
        );
    }
}
