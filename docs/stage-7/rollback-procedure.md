# Prosedur Rollback (Pemulihan Rilis)

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

---

## 1. Tujuan

Memberikan panduan cepat dan aman untuk mengembalikan aplikasi ke kondisi stabil sebelumnya apabila rilis baru menimbulkan gangguan layanan, kesalahan fungsi kritis, atau risiko keamanan.

## 2. Kriteria Pemicu Rollback

Pertimbangkan rollback segera apabila salah satu kondisi berikut terjadi pasca-deployment:

- Halaman utama (`/`) atau halaman login (`/login`) gagal dimuat (HTTP 500 berkelanjutan).
- Terjadi kegagalan autentikasi atau celah otorisasi/RBAC (misalnya pengguna non-DKP dapat melihat data keuangan atau pengguna tanpa izin membuka dokumen privat).
- Kerusakan data, duplikasi transaksi, atau kegagalan migrasi skema basis data.
- Penurunan performa ekstrem atau *timeout* berulang yang mengganggu operasional sekretariat.

## 3. Rollback Kode Aplikasi (Tanpa Perubahan Skema DB)

Jika rilis bermasalah **tidak** disertai migrasi basis data yang merusak kompatibilitas mundur:

```bash
cd /var/www/paroki-santo-lusiano

# 1. Aktifkan mode pemeliharaan
php artisan down --retry=60

# 2. Periksa commit stabil sebelumnya
cat /var/backups/paroki_prev_commit.txt

# 3. Kembalikan kode ke commit stabil (gunakan checkout/reset terarah sesuai kebijakan server)
PREV_COMMIT=$(cat /var/backups/paroki_prev_commit.txt)
git checkout "$PREV_COMMIT"

# 4. Sinkronkan ulang dependency & aset
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build

# 5. Bangun ulang cache Laravel
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Restart queue worker
php artisan queue:restart

# 7. Aktifkan kembali aplikasi
php artisan up
```

> [!NOTE]
> Jika terjadi *rollback* kode, pastikan perbaikan permanen tetap dibuat pada branch baru di GitHub sebelum mencoba rilis ulang ke `main`. Jangan menggunakan `git push --force`.

## 4. Peringatan Ketat Rollback Basis Data

> [!CAUTION]
> **Jangan** menjalankan `php artisan migrate:rollback` secara membabi buta di lingkungan produksi.

1. Jika migrasi bersifat **additive** (menambah kolom nullable atau tabel baru), membiarkan tabel/kolom baru tetap ada biasanya jauh lebih aman daripada melakukan rollback yang berpotensi menghapus data yang sudah masuk.
2. Jika migrasi merusak data atau skema tidak kompatibel dengan kode lama:
   - Biarkan aplikasi dalam mode `php artisan down`.
   - Evaluasi apakah diperlukan pemulihan dari **backup pra-deployment** PostgreSQL atau *point-in-time recovery* (PITR) Supabase.
   - Pemulihan database produksi **wajib** mendapat persetujuan tertulis dari Pastor Paroki/Pimpinan Pengelola dan Administrator Teknis.
3. Simpan ekspor log atau snapshot kondisi error sebelum menimpa database agar analisis akar masalah tetap dapat dilakukan.

## 5. Verifikasi Pasca-Rollback

1. Pastikan `/`, `/login`, `/dashboard`, dan direktori wilayah kembali berfungsi normal.
2. Jalankan *smoke test* autentikasi, RBAC, dan isolasi modul keuangan.
3. Periksa `storage/logs/laravel.log` untuk memastikan tidak ada error baru.
4. Uji akses file privat (dokumen sakramen) agar tetap terlindungi.

## 6. Pencatatan Insiden

Setiap rollback wajib dicatat dalam dokumen insiden dengan format minimal:

| Komponen | Keterangan |
| :--- | :--- |
| Tanggal & Waktu Kejadian | YYYY-MM-DD HH:MM WIB |
| Commit Bermasalah vs Commit Stabil | `<hash-baru>` → `<hash-lama>` |
| Gejala & Dampak | Deskripsi singkat fitur/pengguna terdampak |
| Status Basis Data | Tidak berubah / Additive dibiarkan / Restore dari backup |
| Akar Masalah (Root Cause) | Hasil investigasi teknis |
| Tindakan Pencegahan | Perbaikan kode/pengujian tambahan sebelum rilis ulang |
| Penanggung Jawab | Nama Administrator Teknis & Pengelola |
