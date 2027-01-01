# 6. Kesiapan Supabase & Audit RLS (`supabase-rls-readiness`)
- **File SQL Tersedia:**
  - `database/sql/rls_helpers.sql` (`app.current_user_id()`, `app.has_role()`, `app.has_permission()`, role `paroki_app_user` `NOBYPASSRLS`).
  - `database/sql/rls_stage2_policies.sql` (hierarki wilayah, umat, keluarga, appointments, profiles, role_scopes).
  - `database/sql/rls_stage5_policies.sql` (**baru — F-RLS-01**: sakramen, jadwal Misa, kegiatan, organisasi, keuangan DKP dengan `REVOKE DELETE`, berita, Warta, notifikasi).
- **Konteks Laravel → PostgreSQL:** `SetPostgresRlsContext` menggunakan `set_config(..., true)` di dalam `DB::transaction()` (aman untuk Supavisor Transaction Pooler `:6543`).
- **Status Uji Remote:** **`MENUNGGU KONFIRMASI / BELUM DIUJI REMOTE`** (project Supabase khusus *Paroki Santo Lusiano* belum dibuat).
