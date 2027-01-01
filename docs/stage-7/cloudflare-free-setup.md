# 6. Panduan Cloudflare Free (`cloudflare-free-setup`)

> **Status Saat Ini:** Belum ada perubahan DNS maupun Cloudflare yang dilakukan.

## Langkah Implementasi (Setelah Domain & Hosting Siap)
1. Pastikan domain resmi paroki aktif di registrar.
2. Buat akun **Cloudflare Free** menggunakan email resmi pengelola IT paroki.
3. Tambahkan domain (*Add a Site*) dan pilih paket **Free**.
4. Tinjau seluruh DNS record hasil pemindaian awal (jangan menghapus record MX/TXT email yang sudah ada!).
5. Ganti nameserver di registrar sesuai nameserver yang diberikan Cloudflare.
6. Tambahkan record **A** atau **CNAME** mengarah ke IP/hostname origin hosting PHP 8.3 native.
7. Aktifkan status **Proxied (awan oranye)** untuk domain web utama (`@` dan `www`).
8. Buka menu **SSL/TLS** → pilih mode **`Full (Strict)`** *hanya setelah origin memiliki sertifikat SSL valid* (mis. Let's Encrypt atau Cloudflare Origin CA).
9. Aktifkan **Always Use HTTPS** dan **Automatic HTTPS Rewrites**.
10. Uji redirect `http://` → `https://` dan pastikan tidak ada *redirect loop*.
11. Aktifkan perlindungan dasar: **Bot Fight Mode** & Security Level `Medium`.

## Aturan Wajib *Cache Rule: Bypass Cache*
**DILARANG melakukan caching publik** pada rute sensitif berikut:
- `/login*`, `/logout*`, `/register*`, `/password*`
- `/dashboard*`, `/admin*`, `/portal*`
- `/api*`, `/wilayah-paroki/api/*`
- `/dashboard/operasional/sakramen*`
- `/dashboard/operasional/keuangan*`
- `/dashboard/umat*`, `/dashboard/keluarga*`

Aset statis `/build/*` dan `/images/*` aman untuk di-cache di CDN.
