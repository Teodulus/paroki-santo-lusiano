# Panduan Migration & Setup Supabase PostgreSQL

## Urutan Migration
1. `0001_01_01_000000_create_users_table` (Tahap 1)
2. `0001_01_01_000001_create_cache_table` (Tahap 1)
3. `0001_01_01_000002_create_jobs_table` (Tahap 1)
4. `2027_01_01_000001_create_rbac_and_audit_tables` (Tahap 1)
5. `2027_01_01_205611_create_master_locations_tables`
6. `2027_01_01_205612_create_territorial_hierarchy_tables`
7. `2027_01_01_205613_create_people_and_families_tables`
8. `2027_01_01_205614_create_appointments_tables`
9. `2027_01_01_205615_create_profiles_and_role_scopes_tables`

## Eksekusi Lokal (Pengembangan)
```bash
php artisan migrate
php artisan db:seed
```

## Eksekusi ke Supabase PostgreSQL (HANYA Setelah Persetujuan)
1. Buat project Supabase khusus Paroki Santo Lusiano (`ap-southeast-1`).
2. Jalankan `php artisan migrate --force` menggunakan **role migrasi** (bukan `paroki_app_user`).
3. Jalankan `database/sql/rls_helpers.sql` dan `database/sql/rls_stage2_policies.sql`.
4. Jalankan `php artisan db:seed --force`.
5. Ubah koneksi runtime aplikasi ke `paroki_app_user` (`NOBYPASSRLS`) via Transaction Pooler port `6543` (`DB_SSLMODE=require`, `DB_PGSQL_EMULATE_PREPARES=true`).
