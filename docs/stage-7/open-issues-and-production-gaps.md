# Daftar Isu Terbuka dan Kesenjangan Menuju Produksi

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

Dokumen ini mencatat secara transparan seluruh item yang **belum diuji di lingkungan remote/staging**, dependensi teknis yang masih perlu dipasang saat provisioning, serta data resmi paroki yang masih berstatus `DATA MENUNGGU KONFIRMASI`.

---

## 1. Pengujian Remote / Staging yang Belum Dilakukan

| ID | Item | Status | Risiko | Tindakan yang Diperlukan |
| :--- | :--- | :---: | :---: | :--- |
| `GAP-01` | Pengujian nyata **Supabase PostgreSQL** (`CHECK` constraints, UUID, migrasi, Supavisor pooler port `6543`) | `NOT TESTED` | High | Jalankan seluruh 16 migrasi & seeder pada project staging Supabase PostgreSQL sebelum go-live. |
| `GAP-02` | Pengujian **Supabase Storage signed URL** untuk bucket privat (dokumen sakramen & bukti keuangan) | `NOT TESTED` | High | Uji unggah, unduh, kedaluwarsa signed URL, dan penolakan akses publik pada bucket privat staging. |
| `GAP-03` | Validasi **PostgreSQL RLS** remote menggunakan role aplikasi `paroki_app_user` (`NOBYPASSRLS`) | `NOT TESTED` | Critical | Terapkan `rls_helpers.sql`, `rls_stage2_policies.sql`, `rls_stage5_policies.sql` pada staging dan uji isolasi lintas wilayah/stasi/lingkungan/non-DKP. |
| `GAP-04` | Pengukuran **Lighthouse Core Web Vitals** (LCP, CLS, INP, Accessibility) pada staging | `NOT TESTED` | Medium | Jalankan audit Lighthouse pada staging setelah hosting & SSL aktif. |
| `GAP-05` | Pengujian visual **lintas browser** (Firefox, Microsoft Edge, Safari) | `NOT TESTED` | Medium | Lakukan uji visual dan responsivitas mobile/desktop di browser selain Chromium. |

## 2. Dependensi Teknis & Infrastruktur Sebelum Produksi

| ID | Kebutuhan | Status | Keterangan |
| :--- | :--- | :---: | :--- |
| `TECH-01` | Package `league/flysystem-aws-s3-v3` | `PENDING` | Diperlukan apabila Laravel mengakses Supabase Storage melalui driver S3. Saat ini pengujian lokal memakai `storage/app/private`. |
| `TECH-02` | Penyedia SMTP Transaksional | `PENDING` | Diperlukan untuk reset password dan notifikasi email produksi. |
| `TECH-03` | Repository GitHub Remote & Push Kode | `PENDING` | Saat ini seluruh commit tersimpan lokal; belum dilakukan `git push` ke GitHub. |
| `TECH-04` | Provisioning VPS Hosting (Opsi A) + Nginx + PHP-FPM 8.3 | `PENDING` | Harga dan penyedia resmi perlu diverifikasi pengelola paroki sebelum pembelian. |
| `TECH-05` | Konfigurasi Domain & Cloudflare Free (`Full Strict`) | `PENDING` | Belum ada perubahan DNS selama Tahap 7. |
| `TECH-06` | Monitoring Uptime & Alerting Otomatis | `PENDING` | Belum dikonfigurasi karena environment produksi belum aktif. |

## 3. Data Resmi Paroki yang Masih `DATA MENUNGGU KONFIRMASI`

| ID | Kelompok Data | Keterangan |
| :--- | :--- | :--- |
| `DATA-01` | Alamat, kontak, jam layanan sekretariat, dan koordinat resmi | Gereja Utama, 6 Stasi, dan 4 Kapel (`Universitas Adimoro`, `CBD Lusiano`, `Sekolah St. Lusiano 1`, `Lanud`) masih berstatus `pending_confirmation` / `NULL`. |
| `DATA-02` | Jadwal Misa resmi & rotasi imam | Termasuk pengesahan akhir English Mass (Minggu 17.00 WIB, Jumat pertama 18.00 WIB bersama Parish John the Apostle) serta nama/rotasi imam resmi. |
| `DATA-03` | Profil paroki, sejarah, visi/misi, DPP & DKP | Konten editorial resmi dan susunan lengkap DPP/DKP belum disediakan. |
| `DATA-04` | Persyaratan resmi 7 pelayanan sakramen | Syarat dokumen, alur pembekalan, dan durasi retensi arsip menunggu pengesahan Pastor Paroki/keuskupan. |
| `DATA-05` | Nomor rekening, QRIS & kanal donasi resmi | Dilarang ditayangkan di `/persembahan` sebelum verifikasi tertulis Pastor Paroki & DKP. |
| `DATA-06` | Pemetaan alamat/perumahan/cluster ke 86 lingkungan | Dibutuhkan agar fitur `Cari Lingkungan Saya` dapat mencocokkan nama jalan/cluster. |
| `DATA-07` | Peta Lingkungan Paroki (`peta-paroki-santo-lusiano.jpg`) | Audit visual menemukan label duplikat (`6`, `8`, `13`, `33`, `48`, `76`) dan label hilang (`9` pada Wil. St. Paulus). Tabel tertulis tetap menjadi acuan utama; peta perlu revisi grafis. |
| `DATA-08` | 109 kelompok nama pengurus yang muncul berulang | Dipertahankan sebagai record `people` terpisah sampai ada verifikasi identitas manual dari Sekretariat. Ejaan berbeda (`Eko Prasetyo` vs `Eko Prasetio`) dipertahankan apa adanya. |
