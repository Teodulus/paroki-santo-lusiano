# Rencana Pemeliharaan dan Monitoring Sistem

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

---

## 1. Tujuan

Menjaga keandalan, keamanan, performa, dan ketersediaan Sistem Informasi Paroki Santo Lusiano secara berkelanjutan setelah sistem resmi berjalan di lingkungan produksi.

## 2. Jadwal Pemeliharaan Berkala

| Frekuensi | Aktivitas Pemeliharaan | Penanggung Jawab |
| :--- | :--- | :--- |
| **Harian** | Memeriksa ketersediaan website publik & login, meninjau error 500 pada log Laravel/Nginx, memastikan backup otomatis database berhasil. | Administrator Teknis |
| **Mingguan** | Meninjau Audit Log (login gagal, perubahan role/scope), memeriksa kapasitas disk & memori server, memeriksa antrean queue/failed jobs (jika aktif), memeriksa publikasi Warta Paroki. | Administrator Teknis / Super Admin |
| **Bulanan** | Rekonsiliasi backup dokumen privat, memeriksa pembaruan keamanan OS (`apt`) & `composer audit` / `npm audit`, memverifikasi daftar akun pengurus aktif vs perubahan jabatan, rekonsiliasi kas/laporan DKP. | Administrator Teknis, Sekretariat & DKP |
| **Kuartalan (3 Bulan)** | Menjalankan **uji restore backup** pada lingkungan staging, meninjau hak akses seluruh role & permission set, meninjau performa/Core Web Vitals pada staging/produksi, rotasi kunci bila diperlukan. | Administrator Teknis & Super Admin |
| **Tahunan** | Evaluasi menyeluruh arsitektur hosting, pembaruan PHP/Laravel sesuai siklus dukungan resmi, audit keamanan berkala, peninjauan retensi arsip, dan pembaruan dokumentasi operasional & SOP. | Tim IT Paroki & Pastor Paroki |

## 3. Indikator Monitoring Utama

| Komponen | Metrik / Hal yang Dipantau | Indikasi Perlu Tindakan |
| :--- | :--- | :--- |
| **Uptime & HTTP Status** | Ketersediaan `/`, `/login`, `/jadwal-misa`, rasio HTTP 4xx/5xx | Downtime > 2 menit atau lonjakan HTTP 500. |
| **Laravel Logs** | `storage/logs/laravel.log` (error/critical/exception) | Exception berulang pada modul kritis (auth, sakramen, keuangan). |
| **Database (Supabase PostgreSQL)** | Koneksi aktif, latensi query, ukuran storage DB, status backup | Koneksi pooler jenuh, error SSL, kegagalan backup harian. |
| **Storage (Dokumen & Media)** | Kapasitas terpakai, kegagalan unggah/unduh, status bucket privat | Mendekati batas kuota atau error otorisasi *signed URL*. |
| **Queue & Scheduler** | Status Supervisor worker, jumlah `failed_jobs`, log eksekusi cron | Job tertahan > 15 menit atau scheduler tidak berjalan. |
| **Sumber Daya Server (VPS)** | Penggunaan CPU, RAM, disk space (`/`, `/var/log`) | CPU/RAM > 85% terus-menerus atau disk terpakai > 80%. |
| **Backup & Keamanan** | Tanggal backup sukses terakhir, SSL expiry, percobaan brute-force | Backup gagal > 24 jam, sertifikat origin < 14 hari menuju kedaluwarsa. |

## 4. Penanganan Peringatan (Alerting)

1. **Prioritas Kritis (Sev-1):** Website tidak dapat diakses, dugaan kebocoran data, atau kegagalan backup berturut-turut → tindak lanjuti segera, aktifkan mode pemeliharaan jika perlu.
2. **Prioritas Tinggi (Sev-2):** Salah satu modul operasional (sakramen, keuangan, unggah warta) gagal → investigasi dalam 2–4 jam kerja.
3. **Prioritas Normal (Sev-3):** Bug tampilan ringan, peringatan pembaruan dependency non-kritis → jadwalkan pada rilis pemeliharaan berikutnya.

## 5. Catatan Monitoring Lokal

Saat ini (Tahap 7), monitoring berbasis cloud/APM eksternal dan alerting email otomatis **belum** dipasang karena lingkungan produksi belum dibangun. Pilihan layanan monitoring dapat dievaluasi pada tahap provisioning produksi.
