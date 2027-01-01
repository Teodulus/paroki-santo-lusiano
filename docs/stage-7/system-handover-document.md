# Dokumen Serah Terima Sistem (System Handover Document)

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  
**Status Serah Terima:** Siap untuk Tinjauan & Persiapan Staging (**Belum Deployed ke Produksi**)

> [!CAUTION]
> Dokumen ini **tidak** memuat password, API key, `service_role` key, token, atau kredensial rahasia apa pun. Seluruh kredensial diserahkan terpisah melalui kanal aman terenkripsi ketika infrastruktur produksi disiapkan.

---

## 1. Ringkasan Eksekutif

Sistem Informasi dan Administrasi Paroki Santo Lusiano terdiri atas website publik dan dashboard administrasi internal berbasis **Laravel 12** (PHP 8.3, Bootstrap 5, Vite), dirancang untuk **Supabase PostgreSQL**, **Supabase Storage**, **Cloudflare Free**, dan **VPS Nginx + PHP-FPM 8.3** (Opsi A). Seluruh pengembangan lokal Tahap 1–6 telah lulus pengujian otomatis (43 test, 333 assertions).

## 2. Identitas & Lokasi Proyek

- Direktori sumber lokal: `/home/antigravity/paroki-santo-lusiano`
- Branch utama pengembangan: `develop` (memuat Tahap 1–6; merge Tahap 6: `9b6b8c0`)
- Branch Tahap 7: `feature/stage-7-deployment-documentation-training`
- Branch produksi target: `main`

## 3. Arsitektur dan Tumpukan Teknologi

| Lapisan | Teknologi |
| :--- | :--- |
| Backend Framework | Laravel 12.x (`PHP 8.3.6`, ekstensi `pdo_pgsql`, `pgsql` terpasang) |
| Frontend | Blade, HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons, Vite |
| Desain Visual | Minimal Neo-Brutalism (palet kaca patri resmi, `Cormorant Garamond` + `Inter`) |
| Database Lokal (Uji) | SQLite |
| Database Target (Produksi) | Supabase PostgreSQL + Supavisor Pooler + SSL + RLS |
| Storage Dokumen Privat | `storage/app/private` (lokal) → Private bucket Supabase Storage (produksi) |
| DNS & Proteksi Tepi | Cloudflare Free (rencana; belum diubah) |

## 4. Ringkasan Modul yang Tersedia

1. **Website Publik (Tahap 3):** Beranda, Profil Paroki, Jadwal Misa (+ English Mass), Direktori Stasi/Wilayah/Lingkungan & Peta, Cari Lingkungan Saya, Informasi Sakramen, Komunitas Kategorial, Berita, Warta Paroki, Persembahan, Kontak, `/sitemap.xml`.
2. **Dashboard Administrasi (Tahap 4):** Dashboard per role, Data Umat, Data Keluarga, Manajemen Wilayah (6/22/86), Manajemen Pengurus (540 appointment, deteksi nama ganda), Manajemen Pengguna & RBAC, Audit Log append-only, Pengaturan.
3. **Modul Operasional (Tahap 5):** Sakramen, Jadwal Misa & Liturgi, Kegiatan & Presensi, Organisasi Kategorial, Keuangan DKP (immutable + reversal), CMS Berita (SoD), Warta Paroki PDF, Notifikasi Internal, Laporan Operasional.

## 5. Struktur Database & Master Data

- **16 file migration** di `database/migrations/`
- **23 Eloquent Model** di `app/Models/` (menggunakan UUID)
- **Master data terverifikasi (`database/data/master_territorial_2027_2030.json`):**
  - 1 Gereja Utama, 6 Stasi, 22 Wilayah (10 GU + 12 Stasi), 86 Lingkungan (1–86 lengkap)
  - 540 appointment pengurus masa bakti 2027–2030 (110 wilayah + 430 lingkungan)
  - 4 Kapel berstatus `pending_confirmation`
  - 109 kelompok nama duplikat dipertahankan sebagai record terpisah tanpa penggabungan otomatis
- **3 file kebijakan SQL RLS:** `database/sql/rls_helpers.sql`, `database/sql/rls_stage2_policies.sql`, `database/sql/rls_stage5_policies.sql`

## 6. Autentikasi, RBAC, dan Keamanan

- **Autentikasi:** Laravel Native Authentication.
- **10 Role Inti:** `super_admin`, `pastor_paroki`, `sekretariat`, `bendahara_dkp`, `koordinator_stasi`, `ketua_wilayah`, `ketua_lingkungan`, `pengurus_kategorial`, `umat`, `pengunjung_publik`.
- **2 Permission Set:** `komsos_editor` (tanpa `news.publish`), `liturgy_coordinator` (tanpa `mass_schedule.verify`).
- **Scoped Access:** `ScopeAccessService` (`Stasi → Wilayah → Lingkungan`).
- **Keamanan Aplikasi:** Middleware `AddSecurityHeaders`, `DocumentStorageService` (MIME-to-extension map & path hardening), Audit Log append-only.

## 7. Ringkasan Hasil Pengujian Tahap 6

| Pemeriksaan | Hasil |
| :--- | :--- |
| `./vendor/bin/pint --test` | PASS (124 file) |
| `composer audit` | PASS (0 advisory) |
| `npm audit` | PASS (0 vulnerability) |
| `npm run build` | PASS (1.27s) |
| `php artisan test` | PASS (**43 test, 333 assertions**) |

## 8. Peta Dokumentasi Proyek

| Direktori | Jumlah | Isi |
| :--- | :-: | :--- |
| `docs/database/` | 9 | ERD, kamus data, RLS Tahap 2, verifikasi master data |
| `docs/admin/` | 8 | Arsitektur dashboard, RBAC, scoping, audit log |
| `docs/modules/` | 10 | Rancangan & panduan 9 modul operasional Tahap 5 |
| `docs/audit/` | 15 | Laporan audit keamanan, integrasi, DB, performa, aksesibilitas |
| `docs/stage-7/` | 25 | Kesiapan deployment, SOP, panduan pengguna, pelatihan, serah terima |

## 9. Daftar Pekerjaan yang Masih Menunggu Verifikasi (Open Items)

Lihat rincian lengkap pada [open-issues-and-production-gaps.md](./open-issues-and-production-gaps.md):

1. Uji nyata migrasi & query pada **Supabase PostgreSQL remote**.
2. Uji unggah/unduh **Supabase Storage signed URL** (+ penambahan `league/flysystem-aws-s3-v3` bila memakai protokol S3).
3. Validasi **PostgreSQL RLS** pada database remote dengan role `paroki_app_user` (`NOBYPASSRLS`).
4. Pengukuran **Lighthouse Core Web Vitals** pada lingkungan staging.
5. Uji visual lintas browser (**Firefox, Edge, Safari**).
6. Konfirmasi data resmi paroki bertanda `DATA MENUNGGU KONFIRMASI`.

## 10. Status Git dan Larangan Operasional Saat Ini

- Belum dilakukan `git push` ke GitHub.
- Belum dilakukan merge Tahap 7 ke `develop` atau `main`.
- Belum dilakukan deployment, perubahan DNS Cloudflare, atau migrasi database Supabase remote.

## 11. Kontak & Kepemilikan Operasional *(Diisi Saat Serah Terima Resmi)*

| Peran | Nama | Kontak Resmi | Status |
| :--- | :--- | :--- | :--- |
| Pastor Paroki | `DATA MENUNGGU KONFIRMASI` | `DATA MENUNGGU KONFIRMASI` | Belum ditetapkan |
| Super Admin / Koordinator IT | `DATA MENUNGGU KONFIRMASI` | `DATA MENUNGGU KONFIRMASI` | Belum ditetapkan |
| Koordinator Sekretariat | `DATA MENUNGGU KONFIRMASI` | `DATA MENUNGGU KONFIRMASI` | Belum ditetapkan |
| Bendahara / DKP | `DATA MENUNGGU KONFIRMASI` | `DATA MENUNGGU KONFIRMASI` | Belum ditetapkan |

## 12. Pengesahan Serah Terima

| Pihak | Nama | Tanda Tangan | Tanggal |
| :--- | :--- | :--- | :--- |
| Tim Pengembang | | | |
| Perwakilan Paroki / Pastor Paroki | | | |
| Administrator Teknis Penerima | | | |
