# SOP Operasional Keuangan DKP

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

> [!CAUTION]
> Modul keuangan (`/dashboard/operasional/keuangan`) tertutup sepenuhnya bagi pengguna non-DKP. Dilarang memasukkan angka transaksi contoh/fiktif sebagai data resmi, dan dilarang menampilkan nomor rekening atau QRIS pada website publik sebelum verifikasi resmi tertulis dari Pastor Paroki & DKP (*DATA MENUNGGU KONFIRMASI*).

---

## 1. Tujuan dan Prinsip Pengendalian Internal

1. **Pemisahan Tugas (*Separation of Duties*):** Pencatatan transaksi (`finance.create` — Bendahara/DKP) dipisahkan dari persetujuan dan *reversal* (`finance.approve` — Pastor Paroki / Super Admin berwenang).
2. **Integritas Data (Immutable):** Transaksi yang telah disetujui/diposting **tidak boleh dihapus**. Setiap koreksi wajib melalui mekanisme **Reversal**.
3. **Kerahasiaan Bukti Transaksi:** Nota, kwitansi, dan mutasi bank disimpan pada penyimpanan privat dan hanya dapat diakses oleh pihak berwenang.
4. **Kejelasan Rekam Jejak:** Setiap penambahan akun, kategori, transaksi, persetujuan, dan reversal tercatat pada Audit Log.

## 2. Pengelolaan Akun Kas dan Bank

1. Hanya buat akun kas/bank yang benar-benar resmi digunakan oleh Paroki Santo Lusiano (status dan nomor rekening resmi: *DATA MENUNGGU KONFIRMASI*).
2. Gunakan nama akun yang jelas dan konsisten (misalnya membedakan kas tunai sekretariat, rekening operasional, atau rekening khusus dana sosial).
3. Penambahan akun baru melalui form akun kas di `/dashboard/operasional/keuangan` dengan izin `finance.create`.

## 3. Pengelolaan Kategori Transaksi

1. Kategori pemasukan dan pengeluaran dikelola langsung oleh DKP agar sesuai dengan pos anggaran paroki.
2. Pastikan setiap kategori memiliki tipe yang jelas (pemasukan atau pengeluaran) sebelum digunakan pada pencatatan transaksi.
3. Hindari membuat kategori ganda dengan nama hampir sama agar rekap laporan tetap akurat.

## 4. Pencatatan Transaksi (Pemasukan & Pengeluaran)

1. Bendahara/DKP login menggunakan akun pribadi dan membuka `/dashboard/operasional/keuangan`.
2. Pastikan tanggal transaksi, akun kas, kategori, jenis (pemasukan/pengeluaran), nominal, dan uraian diisi lengkap dan akurat.
3. Sistem menghasilkan nomor transaksi unik secara otomatis.
4. Status awal transaksi adalah menunggu persetujuan (*pending/draft* sesuai alur sistem) dan belum dapat dihapus setelah diposting.
5. Simpan bukti fisik secara rapi dan arsipkan bukti digital di penyimpanan privat bila fitur unggah digunakan.

## 5. Prosedur Persetujuan Transaksi

1. Pihak berwenang (`finance.approve` — Pastor Paroki / Super Admin yang ditunjuk) memeriksa kesesuaian nominal, kategori, akun kas, dan keterangan transaksi.
2. Jika sesuai, klik **Setujui** (`/dashboard/operasional/keuangan/transaksi/{id}/setujui`).
3. Jika terdapat kesalahan sebelum disetujui, koordinasikan koreksi dengan Bendahara/DKP sebelum menyetujui.

## 6. Prosedur Reversal (Koreksi Transaksi Tercatat)

Apabila ditemukan kesalahan pada transaksi yang **sudah disetujui/diposting**:

1. **Jangan** menghapus data transaksi secara manual di database.
2. Pihak berwenang (`finance.approve`) menjalankan fungsi **Reversal** (`/dashboard/operasional/keuangan/transaksi/{id}/reversal`) dengan mencantumkan alasan koreksi yang jelas.
3. Sistem mempertahankan transaksi asli beserta catatan reversal agar jejak audit tetap utuh.
4. Jika diperlukan pencatatan ulang nominal/pos yang benar, buat transaksi baru melalui alur pencatatan dan persetujuan standar.

## 7. Publikasi Informasi Donasi, Rekening, dan QRIS

1. Halaman publik `/persembahan` hanya boleh memuat informasi rekening, QRIS, atau kanal donasi yang telah **diverifikasi dan disetujui secara tertulis** oleh Pastor Paroki dan DKP.
2. Selama belum ada verifikasi resmi, halaman tersebut wajib mempertahankan status `DATA MENUNGGU KONFIRMASI`.
3. Laporan keuangan internal yang terperinci tidak boleh dipublikasikan secara otomatis ke website umum.

## 8. Rekapitulasi dan Pelaporan Berkala

1. Gunakan modul Laporan Operasional (`/dashboard/operasional/laporan`) untuk meninjau ringkasan keuangan sesuai izin `report.view` dan `finance.view`.
2. Lakukan rekonsiliasi antara catatan sistem, kas fisik, dan mutasi rekening bank minimal **setiap akhir bulan**.
3. Simpan berita acara rekonsiliasi bulanan sebagai arsip resmi DKP.
