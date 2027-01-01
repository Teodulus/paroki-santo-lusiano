# Checklist Deployment Staging, Lighthouse, & Lintas Browser (Langkah 4)

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Arsitektur Target:** Opsi A — VPS / Managed Laravel Hosting (PHP 8.3 + Nginx + PHP-FPM) + Supabase PostgreSQL/Storage + Cloudflare Free  
**Status:** Siap Dijalankan Saat Server Staging Disediakan

---

## 1. Prasyarat Sebelum Deployment Staging

- [ ] `GAP-01` & `GAP-03` selesai pada `paroki-santo-lusiano-staging` (**SUDAH PASS** — lihat [supabase-staging-verification-report.md](./supabase-staging-verification-report.md)).
- [ ] `GAP-02`: Jalankan `php scripts/verify_supabase_staging_e2e.php` dengan S3 Access Key staging → **semua 7 cek PASS**.
- [ ] Jalankan `php artisan db:seed --force` langsung ke `paroki-santo-lusiano-staging` via `pdo_pgsql` (pastikan 6 stasi, 22 wilayah, 86 lingkungan, 540 appointment masuk utuh).
- [ ] Konfigurasi `APP_ENV=staging`, `APP_DEBUG=false`, `APP_KEY` baru, `DB_SSLMODE=require`, dan `FILESYSTEM_DISK_PRIVATE=supabase_private`.
- [ ] Konfirmasi seluruh data resmi pada [parish-data-confirmation-workbook.md](./parish-data-confirmation-workbook.md) yang akan ditampilkan di publik.

## 2. Langkah Ringkas Deployment Staging

1. Clone branch `develop` (atau `feature/staging-supabase-verification` sebelum merge) pada VPS staging Ubuntu + Nginx + PHP 8.3-FPM.
2. Jalankan `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`.
3. Pasang SSL origin (Let's Encrypt / Cloudflare Origin CA) dan atur mode SSL Cloudflare ke `Full (Strict)` jika memakai domain staging.
4. Atur cache bypass Cloudflare untuk `/login`, `/register`, `/logout`, `/dashboard/*`, dan `/api/*`.
5. Jalankan `php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache`.

## 3. Pengujian Lighthouse Core Web Vitals (`GAP-04`)

Jalankan pada URL staging HTTPS (mode *Desktop* & *Mobile*):

| Halaman Uji | Target Performance | Target Accessibility | Target Best Practices | Target SEO | Aktual |
| :--- | :---: | :---: | :---: | :---: | :---: |
| `/` (Beranda) | ≥ 85 | ≥ 90 | ≥ 90 | ≥ 90 | `NOT TESTED` |
| `/jadwal-misa` | ≥ 85 | ≥ 90 | ≥ 90 | ≥ 90 | `NOT TESTED` |
| `/wilayah-paroki/cari-lingkungan` | ≥ 85 | ≥ 90 | ≥ 90 | ≥ 90 | `NOT TESTED` |
| `/berita` & `/warta-paroki` | ≥ 85 | ≥ 90 | ≥ 90 | ≥ 90 | `NOT TESTED` |
| `/login` | ≥ 85 | ≥ 90 | ≥ 90 | ≥ 90 | `NOT TESTED` |

## 4. Pengujian Visual Lintas Browser (`GAP-05`)

| Browser | Desktop (1440px) | Tablet (768px) | Mobile (390px) | Offcanvas Menu | Status |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Google Chrome / Chromium | — | — | — | — | `PENDING STAGING` |
| Mozilla Firefox | — | — | — | — | `NOT TESTED` |
| Microsoft Edge | — | — | — | — | `NOT TESTED` |
| Apple Safari (macOS/iOS) | — | — | — | — | `NOT TESTED` |

## 5. Gate Menuju Produksi (`main`)

Jangan merge ke `main` atau melakukan deployment produksi sebelum:
1. Seluruh item `GAP-01` s.d. `GAP-05` berstatus **PASS**.
2. `feature/staging-supabase-verification` sudah di-review dan di-merge ke `develop`.
3. Persetujuan tertulis Pastor Paroki / pengelola untuk *go-live* telah diperoleh.
