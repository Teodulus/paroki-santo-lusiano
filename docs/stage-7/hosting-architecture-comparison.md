# 2. Perbandingan Arsitektur Hosting & Deployment (`hosting-architecture-comparison`)

Evaluasi tiga opsi hosting realistis untuk **Laravel 12 + PHP 8.3** yang mengelola data umat, dokumen sakramen, dan keuangan DKP.

| Kriteria | 1. VPS (Ubuntu + Nginx + PHP-FPM) | 2. Managed Laravel Hosting (mis. Forge/Ploi/Railway/Fly.io/Render) | 3. Serverless / Vercel (`vercel-php` community runtime) |
| :--- | :--- | :--- | :--- |
| Kompatibilitas Laravel 12 | Penuh (100% native) | Penuh (100% native) | Terbatas (runtime komunitas, bukan first-party) |
| Dukungan PHP 8.3 + `pdo_pgsql` | Penuh (kontrol langsung) | Penuh | Bergantung versi runtime komunitas |
| Dukungan PostgreSQL (Supabase) | Stabil (pooler `:6543` / direct) | Stabil | Risiko *connection spike* bila salah pooling |
| Persistent Storage | Tersedia (tetap disarankan Supabase Storage) | Tersedia / volume | **Tidak ada** (*read-only* kecuali `/tmp`) |
| Queue Worker (`queue:work`) | Didukung penuh (Supervisor) | Didukung penuh | **Tidak didukung** secara native |
| Scheduler (`schedule:run`) & Cron | Didukung penuh (systemd/cron) | Didukung penuh | Harus memakai cron eksternal |
| WebSocket (opsional masa depan) | Didukung (Laravel Reverb) | Didukung | Tidak didukung native |
| SSL/TLS | Let's Encrypt / Cloudflare Origin CA | Otomatis | Otomatis |
| Kemudahan Backup | Manual/otomatis (terjadwal) | Terkelola / mudah | Hanya kode (data tetap di Supabase) |
| Skalabilitas | Vertikal + horizontal (setup manual) | Tinggi & cepat | Otomatis untuk stateless HTTP |
| Kompleksitas Maintenance | Sedang–Tinggi (butuh admin Linux) | Rendah–Sedang | Rendah untuk frontend, **Tinggi** untuk Laravel |
| Risiko Operasional | Salah hardening OS bila tanpa SOP | Ketergantungan vendor | Kerusakan runtime/ekstensi pada pembaruan PHP |
| Komponen Biaya | Server VPS + domain + backup (*verifikasi di situs resmi*) | Langganan platform + DB + domain (*verifikasi di situs resmi*) | Kuota serverless + worker eksternal (*verifikasi di situs resmi*) |

*(Harga tidak dicantumkan karena bersifat dinamis — wajib diverifikasi langsung pada halaman harga resmi penyedia saat pengadaan.)*

## Rekomendasi Resmi: **Opsi A — Hosting PHP 8.3 Native (Managed Laravel Hosting atau VPS Ubuntu) + Supabase + Cloudflare Free**
- Memenuhi seluruh kebutuhan stabilitas Laravel 12 (session, queue, scheduler, `pdo_pgsql`, keamanan dokumen sakramen & transaksi keuangan).
- **Vercel** tidak dipaksakan untuk backend monolith Laravel; tetap dapat digunakan bila di masa depan dibutuhkan microsite/frontend terpisah.
