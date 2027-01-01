# Laporan Verifikasi Laravel S3 Driver & Supabase Storage (Langkah 2)

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Branch Aktif:** `feature/staging-supabase-verification`  
**Project Staging Supabase:** `paroki-santo-lusiano-staging` (`gskobjbxjhwzlxuotnkl`)  
**Endpoint S3 Staging:** `https://gskobjbxjhwzlxuotnkl.supabase.co/storage/v1/s3`  
**Tanggal Verifikasi:** 1 Januari 2027  

> [!IMPORTANT]
> Sesuai prinsip keamanan, **tidak ada kredensial S3 asli** yang disimpan di `.env`, dokumentasi, atau Git. Project `Teodulus's Project` dan `CalendarDB`, branch `main`, DNS/Cloudflare, serta environment production **tidak disentuh**.

---

## 1. Perubahan Konfigurasi & Kode

| File | Perubahan |
| :--- | :--- |
| `composer.json` & `composer.lock` | Memasang `league/flysystem-aws-s3-v3` **v3.35.3** beserta dependensi (`aws/aws-sdk-php` 3.416.2, `aws/aws-crt-php` v1.2.7, `mtdowling/jmespath.php` 2.11.0, `symfony/filesystem` v7.4.28). `composer audit` bersih (0 advisory). |
| `config/filesystems.php` | Menambahkan disk `supabase_private` (`visibility: private`, `use_path_style_endpoint: true`) dan `supabase_public` (`visibility: public`, `use_path_style_endpoint: true`). |
| `.env.example` | Menambahkan placeholder variabel `SUPABASE_STORAGE_ENDPOINT`, `SUPABASE_STORAGE_KEY`, `SUPABASE_STORAGE_SECRET`, `SUPABASE_STORAGE_REGION`, `SUPABASE_STORAGE_BUCKET_PRIVATE`, `SUPABASE_STORAGE_BUCKET_PUBLIC`, `SUPABASE_STORAGE_PUBLIC_URL`, `FILESYSTEM_DISK_PRIVATE`, `FILESYSTEM_DISK_PUBLIC`. |
| `app/Services/DocumentStorageService.php` | Mendukung pemilihan disk privat/publik berbasis environment (default tetap `local`/`public` untuk uji lokal) serta menambahkan method `temporarySignedUrl(string $disk, string $path, int $ttlSeconds = 300)` dengan proteksi *path traversal*. |

---

## 2. Hasil Pengujian Langkah 2

| Item Uji | Status | Hasil Aktual |
| :--- | :---: | :--- |
| Instalasi `league/flysystem-aws-s3-v3` (PHP 8.3 + Laravel 12) | **PASS** | Terpasang `3.35.3`, tanpa konflik, tanpa security advisory. |
| Format URL *path-style* & generasi Signed URL (`AWS4-HMAC-SHA256`) | **PASS** *(lokal/in-memory)* | `https://gskobjbxjhwzlxuotnkl.supabase.co/storage/v1/s3/sacrament-documents/sacrament-app-1/test.pdf` dengan `X-Amz-Algorithm=AWS4-HMAC-SHA256`, `X-Amz-Expires=300`, dan `X-Amz-Signature` terbentuk benar. |
| Proteksi *path traversal* pada `temporarySignedUrl()` | **PASS** | Input `../secret.pdf` ditolak `HTTP 400`. |
| Laravel Pint (`config/filesystems.php`, `DocumentStorageService.php`) | **PASS** | 2 file lulus standar kode Laravel. |
| Akses publik tanpa autentikasi ke bucket privat `sacrament-documents` | **PASS** | `curl` ke `/storage/v1/object/public/sacrament-documents/nonexistent-check.pdf` ditolak **`HTTP 400`** (tidak terbuka publik). |
| **Live** upload PDF, download PDF, dan verifikasi **Signed URL expired** ke Supabase Storage remote | **PENDING** | Menunggu kredensial S3 Access Key khusus runtime (`SUPABASE_STORAGE_KEY` & `SUPABASE_STORAGE_SECRET`) dari Dashboard Supabase Staging → **Storage → Settings → S3 Access Keys**. **Belum** diklaim lulus sebelum diuji nyata. |
| Uji `php artisan test` (regresi lokal) | **PASS** | **43 passed (333 assertions)** dalam `43.15s`. |

---

## 3. Panduan Uji End-to-End Nyata (Setelah S3 Key Staging Tersedia)

1. Buka Dashboard Supabase project `paroki-santo-lusiano-staging` → **Storage → Settings → S3 Access Keys** → buat access key khusus staging (simpan hanya di `.env` server/lokal yang tidak ter-track Git).
2. Atur di `.env` staging (JANGAN di-commit):
   ```env
   FILESYSTEM_DISK_PRIVATE=supabase_private
   FILESYSTEM_DISK_PUBLIC=supabase_public
   SUPABASE_STORAGE_ENDPOINT=https://gskobjbxjhwzlxuotnkl.supabase.co/storage/v1/s3
   SUPABASE_STORAGE_REGION=ap-southeast-1
   SUPABASE_STORAGE_BUCKET_PRIVATE=sacrament-documents
   SUPABASE_STORAGE_BUCKET_PUBLIC=warta-public
   SUPABASE_STORAGE_KEY=<STAGING_S3_ACCESS_KEY>
   SUPABASE_STORAGE_SECRET=<STAGING_S3_SECRET_KEY>
   ```
3. Uji upload, download, generasi Signed URL berumur pendek (mis. `30` detik), tunggu > 35 detik, lalu pastikan URL lama mengembalikan **HTTP 403/400** (expired).
4. Setelah seluruh uji live **PASS**, baru lanjutkan merge `feature/staging-supabase-verification` ke `develop`.
