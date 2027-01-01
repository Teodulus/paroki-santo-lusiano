# Rancangan RLS Policy — Tahap 2 (PostgreSQL / Supabase)

File SQL siap pakai: `database/sql/rls_stage2_policies.sql`.

## Prinsip Inti
1. **Non-Bypass App Role:** Koneksi aplikasi Laravel memakai `paroki_app_user` (`LOGIN`, `NOSUPERUSER`, `NOBYPASSRLS`). Tidak pernah memakai `service_role`.
2. **Konteks Transaksi:** Middleware `SetPostgresRlsContext` menyuntikkan `app.current_user_id` menggunakan `set_config(..., true)` di dalam `DB::transaction()`.
3. **Keterbatasan Pooling (Supavisor `:6543`):** Konteks `SET LOCAL` **hanya berlaku di dalam transaksi yang sama**; tidak bertahan antar transaksi terpisah.
4. **Status Uji Remote:** `MENUNGGU KONFIRMASI` (project Supabase khusus Paroki Santo Lusiano belum dibuat). Pengujian RLS PostgreSQL nyata akan dijalankan setelah project Supabase / PostgreSQL uji tersedia.
