# Laporan Verifikasi Supabase Staging (Langkah 1)

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Project Staging Supabase:** `paroki-santo-lusiano-staging` (`gskobjbxjhwzlxuotnkl`)  
**Organisasi:** `manajemen kualitas muttu` (`vtyazclvwwfdgjwafkzt`)  
**Region:** `ap-southeast-1` (Singapura)  
**Engine:** PostgreSQL `17.12`  
**URL Project:** `https://gskobjbxjhwzlxuotnkl.supabase.co`  
**Biaya Dikutip:** \$0 / bulan  
**Tanggal Verifikasi:** 1 Januari 2027  

> [!IMPORTANT]
> Project **`Teodulus's Project`** (`lmditrxdyajnkosbqqhn`) dan **`CalendarDB`** (`rfilzxpvinfofbpuvigr`) **tidak disentuh** dan tetap berstatus `INACTIVE`. Branch `main` **tidak diubah**. Tidak ada kredensial/secret asli yang disimpan di dokumen ini atau repository Git.

---

## 1. Ringkasan Hasil Pengujian

| Area Pengujian | Status | Hasil Aktual |
| :--- | :---: | :--- |
| Pembuatan project staging terpisah | **PASS** | `paroki-santo-lusiano-staging` aktif (`ACTIVE_HEALTHY`) di `ap-southeast-1`. |
| Kompilasi & penerapan 16 migrasi Laravel (PostgreSQL DDL) | **PASS** | **68 tabel**, **97 foreign key**, **5 custom `CHECK` constraint** (`chk_*`) berhasil diterapkan di PostgreSQL 17.12 tanpa error. |
| Role runtime non-bypass `paroki_app_user` | **PASS** | Dibuat dengan `NOLOGIN NOSUPERUSER NOBYPASSRLS NOCREATEDB NOCREATEROLE` (password diset nanti via secret manager saat VPS staging terhubung). |
| Penerapan 3 file SQL RLS (`rls_helpers.sql`, `rls_stage2_policies.sql`, `rls_stage5_policies.sql`) | **PASS** | Seluruh fungsi helper (`app.*`) dan policy berhasil diterapkan tanpa error. |
| Temuan staging: 16 tabel Tahap 1 belum mengaktifkan RLS | **FIXED** | Ditambahkan [rls_stage1_hardening.sql](../../database/sql/rls_stage1_hardening.sql) dan diterapkan di staging → **68 / 68 tabel `public` kini `rowsecurity = true`** (`0` disabled). |
| Uji enforcement RLS & `CHECK` constraint nyata di PostgreSQL 17.12 | **PASS** | Semua skenario `T1`–`T5` + `chk_wilayah_parent_relation` lulus sebagai `paroki_app_user` (data sintetis di-rollback penuh). |
| Pembuatan 4 bucket Supabase Storage | **PASS** | 3 bucket privat (`sacrament-documents`, `finance-proofs`, `internal-archives`) dan 1 bucket publik PDF (`warta-public`) terkonfigurasi dengan batas ukuran & MIME type. |
| Uji `php artisan db:seed` (540 appointment, 86 lingkungan, 22 wilayah, 6 stasi) via `pdo_pgsql` | **PENDING** | Menunggu `DB_PASSWORD` / kredensial Supavisor pooler staging pada environment server/lokal (tidak disimpan di chat/Git). |
| Uji upload/download **Storage Signed URL** dari Laravel | **PENDING** | Menunggu Langkah 2 (`league/flysystem-aws-s3-v3`) dan kredensial S3 Storage staging. |

---

## 2. Detail Hasil Uji Enforcement RLS (`paroki_app_user`)

Pengujian dijalankan dalam blok transaksi dengan rollback otomatis sehingga tidak meninggalkan data sintetis pada staging:

| Kode | Skenario Uji | Hasil |
| :--- | :--- | :---: |
| `CHK` | Insert `wilayah` dengan `wilayah_type = 'main_church'` dan `stasi_id IS NOT NULL` | **PASS** — ditolak `check_violation` (`chk_wilayah_parent_relation`). |
| `T1` | Konteks anonim/publik (`app.current_user_id` kosong) membaca `financial_transactions`, `sacrament_applications`, dan `news` | **PASS** — `0` transaksi, `0` pengajuan sakramen, hanya `1` berita `published` (draft tersembunyi). |
| `T2` | `umat` A membaca `sacrament_applications` | **PASS** — hanya melihat `1` pengajuan miliknya sendiri (pengajuan `umat` B tersembunyi). |
| `T3` | `sekretariat` (non-DKP) membaca `financial_transactions` dan `sacrament_applications` | **PASS** — `0` transaksi keuangan, `2` pengajuan sakramen. |
| `T4` | `bendahara_dkp` membaca lalu mencoba `DELETE` pada `financial_transactions` | **PASS** — melihat `1` transaksi, `DELETE` ditolak `insufficient_privilege`. |
| `T5` | `paroki_app_user` mencoba `DELETE` pada `audit_logs` | **PASS** — ditolak `insufficient_privilege` (append-only terjaga). |

---

## 3. Konfigurasi Bucket Storage Staging

| Bucket ID | Publik? | Batas Ukuran | MIME Type Diizinkan |
| :--- | :---: | :---: | :--- |
| `sacrament-documents` | `false` (Privat) | 10 MB | `application/pdf`, `image/jpeg`, `image/png` |
| `finance-proofs` | `false` (Privat) | 10 MB | `application/pdf`, `image/jpeg`, `image/png` |
| `internal-archives` | `false` (Privat) | 20 MB | `application/pdf`, `image/jpeg`, `image/png` |
| `warta-public` | `true` (Publik) | 20 MB | `application/pdf` |

---

## 4. Temuan Tambahan yang Ditemukan & Ditangani

1. **16 tabel Tahap 1 tanpa RLS (`rls_stage1_hardening.sql`):**
   - Sebelum hardening, tabel `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `roles`, `permissions`, `role_permissions`, `permission_sets`, `permission_set_permissions`, `user_roles`, `user_permission_sets`, dan `user_permission_overrides` berstatus `rowsecurity = false`.
   - File [rls_stage1_hardening.sql](../../database/sql/rls_stage1_hardening.sql) menutup akses PostgREST (`anon` / `authenticated`) secara *deny-by-default* dan mengizinkan hanya role runtime Laravel `paroki_app_user`.
2. **Keanggotaan role pengujian di PostgreSQL 17:**
   - Pada PostgreSQL 17, role `postgres` memerlukan `GRANT paroki_app_user TO postgres;` untuk menjalankan `SET LOCAL ROLE paroki_app_user;` saat pengujian RLS dari SQL Editor.

---

## 5. Langkah Selanjutnya (Langkah 2)

1. Pasang **`league/flysystem-aws-s3-v3`** pada proyek Laravel dan tambahkan disk `supabase_private` / `supabase_public` di `config/filesystems.php`.
2. Hubungkan kredensial staging (`.env.staging` di luar Git) lalu jalankan `php artisan db:seed --force` langsung ke `paroki-santo-lusiano-staging` dan uji upload/download **Signed URL** end-to-end.
