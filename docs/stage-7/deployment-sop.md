# SOP Deployment dan Release Management

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  
**Status:** Siap Digunakan Setelah Infrastruktur Staging/Produksi Disetujui  

> [!IMPORTANT]
> Dokumen ini adalah prosedur standar (SOP) untuk deployment di masa mendatang. Tahap 7 **tidak** melaksanakan deployment ke staging maupun produksi.

---

## 1. Tujuan dan Ruang Lingkup

SOP ini mengatur langkah standar rilis kode, perubahan konfigurasi, dan migrasi basis data aplikasi Laravel 12 ke lingkungan *staging* maupun *produksi* secara terkendali, terdokumentasi, dan dapat dipulihkan (*reversible*).

## 2. Peran dan Persetujuan

| Peran | Tanggung Jawab |
| :--- | :--- |
| **Administrator Teknis / DevOps** | Menjalankan perintah rilis, verifikasi teknis, dan *smoke test*. |
| **Super Admin Sistem** | Memeriksa konfigurasi RBAC, status audit log, dan hasil *smoke test*. |
| **Pastor Paroki / Pimpinan Pengelola** | Memberikan persetujuan tertulis sebelum rilis ke produksi, terutama jika memengaruhi layanan umat atau data sensitif. |

## 3. Sebelum Deployment (Pre-Deployment Checklist)

1. **Persetujuan Pengelola:** Pastikan tiket rilis telah disetujui secara tertulis.
2. **Backup Terbaru:**
   - Ambil *backup* basis data PostgreSQL sebelum menjalankan migrasi apa pun.
   - Simpan snapshot konfigurasi `.env` produksi secara aman di luar repository.
3. **Pemeriksaan Git:**
   - Pastikan rilis berasal dari branch `main` yang telah melalui pengujian pada `develop` dan *staging*.
   - Catat *commit hash* sebelum rilis sebagai titik *rollback*.
   - Pastikan working tree bersih (`git status`).
4. **Pemeriksaan Kualitas & Keamanan Lokal/CI:**
   - `./vendor/bin/pint --test` lulus.
   - `composer audit` tidak memiliki kerentanan kritis.
   - `npm audit` tidak memiliki kerentanan kritis.
   - `php artisan test` lulus seluruhnya.
5. **Pemeriksaan Environment (`.env`):**
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL` menggunakan HTTPS resmi.
   - Kredensial Supabase PostgreSQL (pooler/SSL) dan Storage valid.
   - Tidak ada kredensial *hardcoded* atau *placeholder* `<SECRET_...>` yang tersisa.
6. **Jadwal Maintenance:** Umumkan jendela pemeliharaan jika rilis melibatkan migrasi skema yang mengubah tabel aktif.

## 4. Prosedur Deployment (VPS Nginx + PHP-FPM 8.3)

Jalankan perintah berikut secara berurutan pada server produksi:

```bash
# 1. Masuk ke direktori aplikasi
cd /var/www/paroki-santo-lusiano

# 2. Catat commit aktif saat ini (untuk rollback)
git rev-parse HEAD > /var/backups/paroki_prev_commit.txt

# 3. Aktifkan mode pemeliharaan
php artisan down --retry=60

# 4. Tarik kode terbaru dari branch main yang telah disetujui
git fetch origin main
git checkout main
git pull --ff-only origin main

# 5. Pasang dependency produksi (tanpa dev dependency)
composer install --no-dev --optimize-autoloader --no-interaction

# 6. Bangun aset frontend
npm ci
npm run build

# 7. Jalankan migrasi basis data (HANYA jika sudah disetujui dan diuji di staging)
php artisan migrate --force

# 8. Bersihkan dan bangun ulang cache Laravel
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 9. Restart queue worker secara halus (jika aktif)
php artisan queue:restart

# 10. Nonaktifkan mode pemeliharaan
php artisan up
```

> [!WARNING]
> **Jangan** menjalankan `php artisan migrate:fresh`, `php artisan db:wipe`, atau perintah destruktif lainnya pada server produksi.

## 5. Smoke Test Wajib Pasca-Deployment

Segera setelah `php artisan up`, lakukan pemeriksaan berikut:

| No. | Pemeriksaan | Hasil yang Diharapkan |
| :-: | :--- | :--- |
| 1 | Beranda (`/`) | HTTP 200, gaya Minimal Neo-Brutalism tampil rapi, tanpa error JS/CSS. |
| 2 | Direktori Wilayah (`/wilayah-paroki/stasi`, `/wilayah`, `/lingkungan`) | Menampilkan 6 stasi, 22 wilayah, 86 lingkungan. |
| 3 | Pencarian Lingkungan (`/wilayah-paroki/cari-lingkungan`) | Form dan endpoint autocomplete bekerja normal. |
| 4 | Jadwal Misa, Berita, Warta Publik | Hanya menampilkan data yang berstatus terbit/terverifikasi. |
| 5 | Login (`/login`) & Logout (`/logout`) | Autentikasi berjalan normal, sesi teregenerasi, tercatat di Audit Log. |
| 6 | Dashboard (`/dashboard`) | Hanya dapat diakses pengguna berizin sesuai role & scope. |
| 7 | Modul Keuangan (`/dashboard/operasional/keuangan`) | Ditolak (403) untuk pengguna non-DKP. |
| 8 | Dokumen Sakramen Privat | Tidak dapat diakses tanpa autentikasi/otorisasi. |
| 9 | Security Headers | Header CSP, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy` aktif. |
| 10 | Log Laravel (`storage/logs/laravel.log`) | Tidak ada lonjakan error 500 atau exception fatal. |

## 6. Pemeriksaan Pasca-Deployment (Post-Deployment)

1. Pantau log aplikasi dan log error Nginx/PHP-FPM selama 30–60 menit pertama.
2. Verifikasi status Cloudflare SSL/TLS `Full (Strict)` dan pastikan halaman privat/dashboard tidak ter-cache.
3. Catat rilis dalam log perubahan operasional (tanggal, versi/commit hash, penanggung jawab, status migrasi, hasil smoke test).
4. Beritahu Sekretariat/pengelola paroki bahwa sistem telah kembali beroperasi normal.
