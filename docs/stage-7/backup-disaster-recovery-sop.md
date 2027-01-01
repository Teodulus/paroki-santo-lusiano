# SOP Backup dan Disaster Recovery

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

> [!NOTE]
> Target RPO/RTO dan jadwal backup pada dokumen ini merupakan **rekomendasi awal** dan perlu disahkan oleh pengelola paroki sesuai paket hosting/Supabase yang dipilih.

---

## 1. Tujuan

Melindungi data umat, keluarga, struktur wilayah, penugasan pengurus, pengajuan dan dokumen sakramen, transaksi keuangan DKP, konten publik, dan audit log dari kehilangan akibat kesalahan manusia, gangguan perangkat keras, serangan siber, atau bencana teknis.

## 2. Target RPO dan RTO Awal (Rekomendasi)

| Kategori Sistem | Rekomendasi RPO (Kehilangan Data Maks.) | Rekomendasi RTO (Waktu Pemulihan Maks.) |
| :--- | :--- | :--- |
| Basis data operasional & keuangan | ≤ 24 jam (lebih ketat jika PITR aktif) | ≤ 4 jam kerja |
| Dokumen privat sakramen & bukti keuangan | ≤ 24 jam | ≤ 8 jam kerja |
| Kode aplikasi & aset web | ≤ 0 (tersimpan di GitHub) | ≤ 2 jam |
| Konfigurasi `.env` produksi | Disimpan terenkripsi setiap perubahan | ≤ 1 jam |

## 3. Matriks Backup

| Jenis Data | Metode Backup | Frekuensi | Penanggung Jawab | Lokasi Penyimpanan | Prosedur Pemulihan (Restore) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Basis Data PostgreSQL (Supabase)** | Backup otomatis platform Supabase + ekspor terenkripsi `pg_dump` | Harian (otomatis) & mingguan (arsip terenkripsi) | Administrator Teknis | Platform Supabase + penyimpanan terenkripsi terpisah (*off-site*) | Restore melalui dashboard Supabase/PITR atau `pg_restore` ke instance bersih lalu uji integritas. |
| **Dokumen Sakramen Privat** | Sinkronisasi objek bucket privat Supabase Storage | Harian / mingguan (inkremental terenkripsi) | Administrator Teknis | Penyimpanan terenkripsi terpisah (akses terbatas) | Unggah ulang ke bucket privat dengan mempertahankan path objek & kebijakan akses non-publik. |
| **Bukti Transaksi Keuangan DKP** | Sinkronisasi objek bucket privat Supabase Storage | Harian / mingguan | Administrator Teknis & DKP | Penyimpanan terenkripsi terpisah | Pulihkan ke bucket privat dan verifikasi kecocokan referensi record transaksi. |
| **Warta Paroki & Media Publik** | Sinkronisasi bucket publik / direktori media | Mingguan | Komsos / Admin Teknis | Cloud storage cadangan | Pulihkan ke bucket publik sesuai path database. |
| **Audit Log** | Termasuk dalam backup database PostgreSQL (+ ekspor arsip triwulanan) | Harian + arsip triwulanan | Super Admin / Admin Teknis | Arsip *read-only* terenkripsi | Pulihkan melalui restore DB; **jangan** pernah mengubah isi baris audit log. |
| **Source Code Aplikasi** | Git & GitHub repository | Setiap perubahan / commit terverifikasi | Developer / Admin Teknis | GitHub (`main` & `develop`) | Clone ulang branch `main` atau tag rilis stabil. |
| **Konfigurasi Server & `.env`** | Ekspor terenkripsi ke *password manager* / brankas rahasia | Setiap perubahan konfigurasi | Administrator Teknis | Brankas rahasia tim IT paroki (**bukan** GitHub) | Salin ulang konfigurasi ke server baru dan jalankan `php artisan config:cache`. |

## 4. Aturan Keamanan Backup

1. Seluruh file *backup* database dan dokumen privat **wajib dienkripsi** saat disimpan di luar platform utama.
2. Terapkan prinsip **3-2-1** bila memungkinkan: 3 salinan data, 2 media berbeda, 1 salinan di luar lokasi utama.
3. Jangan pernah menyimpan hasil *dump* database atau arsip dokumen privat di dalam repository GitHub atau folder publik web server.
4. Batasi akses file *backup* hanya kepada Administrator Teknis dan Super Admin yang ditunjuk.

## 5. Skenario Pemulihan Bencana (Disaster Recovery)

### Skenario A: Kesalahan Hapus/Ubah Data Operasional oleh Pengguna
1. Hentikan perubahan lanjutan pada modul terkait.
2. Periksa Audit Log untuk mengidentifikasi waktu dan data yang terdampak.
3. Jika memungkinkan, perbaiki melalui mekanisme aplikasi (misalnya *reversal* untuk keuangan).
4. Jika data hilang permanen, lakukan restore ke database *sementara* (staging), ekstrak hanya baris yang hilang, lalu verifikasi sebelum dimasukkan ke produksi.

### Skenario B: Server VPS Hosting Tidak Tersedia
1. Sediakan VPS baru dengan Ubuntu + Nginx + PHP-FPM 8.3 sesuai panduan arsitektur produksi.
2. Clone kode rilis stabil dari GitHub (`main`).
3. Terapkan konfigurasi `.env` dari brankas rahasia terenkripsi.
4. Jalankan `composer install --no-dev`, `npm ci && npm run build`, dan optimasi cache.
5. Arahkan DNS Cloudflare ke IP server baru dan uji SSL `Full (Strict)`.
6. Lakukan *smoke test* menyeluruh.

### Skenario C: Pemulihan Database Total
1. Aktifkan mode pemeliharaan (`php artisan down`).
2. Siapkan project/instance PostgreSQL baru atau gunakan fitur restore Supabase.
3. Pulihkan skema dan data dari backup terverifikasi terakhir.
4. Pastikan ekstensi, constraint, dan kebijakan RLS terpasang lengkap.
5. Verifikasi jumlah master data (6 stasi, 22 wilayah, 86 lingkungan, 540 appointment) dan integritas transaksi keuangan.
6. Nonaktifkan mode pemeliharaan setelah *smoke test* lulus.

## 6. Uji Restore Berkala

Backup dianggap **tidak teruji** hingga proses pemulihan berhasil diuji. Lakukan simulasi restore ke lingkungan *staging* minimal **1 kali setiap kuartal (3 bulan)** dan catat hasilnya:

- Tanggal uji restore.
- Sumber backup yang digunakan.
- Waktu total pemulihan aktual (dibandingkan RTO).
- Hasil verifikasi tabel utama, transaksi, dan dokumen privat.
- Kendala yang ditemukan dan tindak lanjut.
