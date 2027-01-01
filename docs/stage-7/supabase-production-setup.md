# 5. Panduan Setup Supabase Production (`supabase-production-setup`)

> **Status Saat Ini:** **`MENUNGGU KONFIRMASI / BELUM DIEKSEKUSI REMOTE`** — jangan menjalankan perintah pada project Supabase lain yang sudah ada (`Teodulus's Project` / `CalendarDB`).

## Langkah Konfigurasi (Setelah Persetujuan)
1. **Buat Project Baru:** Buat project khusus *Paroki Santo Lusiano* di Supabase Dashboard.
2. **Pilih Region:** Disarankan **`ap-southeast-1` (Singapore)** untuk latensi optimal dari Jatiluhur Selatan / Indonesia.
3. **Pengaturan PostgreSQL & SSL:** Catat host **Supavisor Transaction Pooler (port `6543`)** dan aktifkan koneksi wajib SSL (`sslmode=require`).
4. **Jalankan Migration (Role Migrasi Terpisah):**
   ```bash
   php artisan migrate --force
   ```
   Gunakan role migrasi hanya saat deploy, bukan untuk runtime harian.
5. **Buat Role Runtime Non-Bypass:** Buat `paroki_app_user` (`LOGIN`, `NOSUPERUSER`, `NOBYPASSRLS`, `NOCREATEDB`, `NOCREATEROLE`) dengan password dari secret manager.
6. **Terapkan Helper & Policy RLS (Berurutan):**
   - `database/sql/rls_helpers.sql`
   - `database/sql/rls_stage2_policies.sql`
   - `database/sql/rls_stage5_policies.sql`
7. **Seed Data Master (Idempotent):** `php artisan db:seed --force`.
8. **Konfigurasi Supabase Storage Buckets:**
   - **Private buckets:** `sacrament-documents`, `internal-archives`, `finance-proofs`.
   - **Public buckets:** `public-media`, `warta-pdf` *(khusus aset yang telah disetujui terbit)*.
9. **Storage Policy & Signed URL:** Nonaktifkan akses baca anonim pada bucket privat; berikan akses unduh hanya via server-side signed URL (`TTL = 300 detik`).
10. **Backup & Recovery:** Aktifkan automated daily backups Supabase sesuai paket yang dipilih dan jadwalkan ekspor terenkripsi tambahan.

## Skenario Pengujian RLS Wajib di Staging
1. Set `SELECT set_config('app.current_user_id', '<USER_KETUA_WIL_A>', true);` lalu query `wilayah` / `lingkungan` → **Wilayah B tidak boleh tampil / modifikasi ditolak**.
2. Query `sacrament_documents` sebagai `umat` B atas pengajuan `umat` A → **0 baris**.
3. Jalankan `DELETE FROM financial_transactions` sebagai `paroki_app_user` → **permission denied**.
4. Query `news`, `warta_editions`, dan `mass_schedules` tanpa user (`NULL`) → hanya baris berstatus **`published`**.
5. Pastikan konteks `app.current_user_id` **hilang otomatis** setelah transaksi `COMMIT` (aman untuk Supavisor `:6543`).
