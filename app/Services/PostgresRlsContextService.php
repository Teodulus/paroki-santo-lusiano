<?php

namespace App\Services;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;

class PostgresRlsContextService
{
    /**
     * Menjalankan closure di dalam transaksi PostgreSQL dengan konteks identitas
     * pengguna Laravel menggunakan `set_config(..., true)` (SET LOCAL).
     *
     * Aman untuk Supabase Supavisor Transaction Pooler (port 6543) karena
     * konteks otomatis terhapus begitu transaksi COMMIT / ROLLBACK.
     */
    public function withUserContext(?User $user, Closure $callback): mixed
    {
        if (! $this->shouldApplyRlsContext()) {
            return $callback();
        }

        $userIdSetting = config('supabase.rls.user_id_setting', 'app.current_user_id');
        $publicFlagSetting = config('supabase.rls.public_flag_setting', 'app.is_public');

        return DB::transaction(function () use ($user, $callback, $userIdSetting, $publicFlagSetting) {
            DB::select(
                'SELECT set_config(?, ?, true), set_config(?, ?, true)',
                [
                    $userIdSetting,
                    $user ? (string) $user->id : '',
                    $publicFlagSetting,
                    $user ? 'false' : 'true',
                ]
            );

            return $callback();
        });
    }

    /**
     * Menjalankan query dalam konteks pengunjung publik (tanpa identitas pengguna).
     */
    public function withPublicContext(Closure $callback): mixed
    {
        return $this->withUserContext(null, $callback);
    }

    private function shouldApplyRlsContext(): bool
    {
        return (bool) config('supabase.rls.enabled', true)
            && DB::connection()->getDriverName() === 'pgsql';
    }
}
