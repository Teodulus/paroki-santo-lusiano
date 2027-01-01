# 1. Rencana & Audit Kesiapan Deployment (`deployment-readiness-plan`)

## Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan
**Periode Kepengurusan:** 2027–2030 | **Branch:** `feature/stage-7-deployment-documentation-training` | **Basis:** Merge Tahap 6 (`9b6b8c0`)

> **Peringatan Penting:** Dokumen ini adalah **rencana persiapan dan audit**, bukan izin untuk langsung melakukan deployment ke produksi.

## Klasifikasi Kesiapan 20 Komponen Sistem

| No | Komponen | Status | Temuan Aktual | Tindakan Sebelum Produksi |
| :-: | :--- | :---: | :--- | :--- |
| 1 | Struktur direktori Laravel 12 | **READY** | Standar modular (`Controllers/Public`, `Controllers/Admin`, `Controllers/Admin/Ops`, `Services`, `Middleware`, `Models`). | — |
| 2 | Konfigurasi `.env` | **READY WITH CONDITIONS** | `.env.example` siap dengan placeholder Supabase; `.env` tidak ter-track Git. | Isi secret asli hanya di server produksi; set `APP_ENV=production`, `APP_DEBUG=false`. |
| 3 | Dependency Composer | **READY** | Minimal (`php ^8.2`, `laravel/framework ^12.0`, `laravel/tinker`), `composer audit` = 0 kerentanan. | Tambahkan `league/flysystem-aws-s3-v3` bila memakai Supabase Storage S3 driver. |
| 4 | Dependency NPM | **READY** | Bootstrap 5, Bootstrap Icons, `@popperjs/core`, `npm audit` = 0 kerentanan. | Jalankan `npm ci && npm run build` pada server/CI. |
| 5 | Database PostgreSQL | **READY WITH CONDITIONS** | `php8.3-pgsql` (`pdo_pgsql`, `pgsql`) aktif di VM; `config/database.php` siap Supavisor `:6543`. | Uji koneksi nyata ke project Supabase PostgreSQL. |
| 6 | Filesystem / Storage | **NOT READY** | Abstraksi `DocumentStorageService` siap di `storage/app/private` lokal. | Buat private/public bucket Supabase & aktifkan adapter/REST client signed URL. |
| 7 | Cache (`database`) | **READY WITH CONDITIONS** | Default `CACHE_STORE=database`. | Pertimbangkan Redis jika beban puncak Hari Raya meningkat. |
| 8 | Session (`database`) | **READY WITH CONDITIONS** | `SESSION_ENCRYPT=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`. | Set `SESSION_SECURE_COOKIE=true` saat HTTPS aktif. |
| 9 | Queue (`database`) | **READY WITH CONDITIONS** | Tabel `jobs` tersedia. | Pasang Supervisor/systemd worker di hosting PHP 8.3 native. |
| 10 | Mail | **READY WITH CONDITIONS** | Masih `MAIL_MAILER=log`. | Konfigurasi SMTP/provider email resmi paroki. |
| 11 | Logging | **READY** | Terpisah antara `storage/logs` dan `audit_logs` (*append-only*, sanitized). | Terapkan log rotation & monitoring error harian. |
| 12 | Scheduler | **NOT TESTED** | `routes/console.php` tersedia, belum ada jadwal cron server. | Tambahkan cron `* * * * * php artisan schedule:run`. |
| 13 | Vite Build | **READY** | `npm run build` sukses (`1.27s`, CSS `46.29 kB` gzip, JS `24.75 kB` gzip). | Pastikan `public/build/` terpublikasi tanpa Vite dev server. |
| 14 | Route & Middleware | **READY** | `97` route aplikasi terproteksi `auth`, `permission`, `scope`, `AddSecurityHeaders`, `SetPostgresRlsContext`. | Verifikasi `php artisan route:cache` di staging. |
| 15 | Auth & RBAC | **READY** | 10 role inti, 2 permission set, `ScopeAccessService`, SoD teruji (`43 passed`). | Lakukan review akun pengurus awal sebelum go-live. |
| 16 | Security Headers | **READY** | `AddSecurityHeaders` aktif (`nosniff`, `SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, CSP `frame-ancestors`). | Uji kembali header setelah di belakang Cloudflare Free. |
| 17 | Error Handling | **READY** | Halaman kustom `403` ramah pengguna, tanpa stack trace di mode produksi. | Tambahkan halaman kustom `404`/`500` bila diperlukan sebelum go-live. |
| 18 | Penyimpanan File Privat | **NOT TESTED** | Teruji di `Storage::fake('local')`; **belum diuji** pada Supabase Storage remote. | Uji upload/download/signed URL + penolakan akses di staging. |
| 19 | Backup | **READY WITH CONDITIONS** | SOP dirancang pada `backup-disaster-recovery-sop.md`. | Aktifkan jadwal otomatis & uji *restore* nyata. |
| 20 | Monitoring | **NOT READY** | Rencana dirancang pada `maintenance-and-monitoring-plan.md`. | Pasang uptime check & alert log error di hosting. |

## Ringkasan Pengujian yang Masih Menunggu Verifikasi Remote
1. Pengujian nyata Supabase PostgreSQL (termasuk `CHECK` constraints & Supavisor `:6543`).
2. Pengujian Supabase Storage *signed URL*.
3. Validasi RLS PostgreSQL pada database remote dengan role `paroki_app_user` (`NOBYPASSRLS`).
4. Pengukuran Lighthouse Core Web Vitals (LCP/INP/CLS) pada staging.
5. Uji visual lintas browser **Firefox**, **Edge**, dan **Safari**.
