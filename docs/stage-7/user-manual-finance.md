# Panduan Pengguna — Bendahara dan DKP

**Role Sistem:** `bendahara_dkp`  
**Cakupan Akses:** Modul Keuangan DKP (`finance`) dan Laporan Operasional yang relevan.  
**Catatan Batasan:** Bendahara/DKP **tidak** mengakses data pribadi sakramen, dokumen umat, atau manajemen pengguna.

---

## 1. Masuk ke Modul Keuangan

1. Login di `/login` menggunakan akun pribadi Anda.
2. Buka menu **Operasional → Keuangan** (`/dashboard/operasional/keuangan`).

## 2. Mengelola Akun Kas dan Kategori

- Gunakan formulir **Tambah Akun** untuk mendaftarkan akun kas/bank resmi paroki.
- Gunakan formulir **Tambah Kategori** untuk mengelompokkan pos pemasukan dan pengeluaran sesuai struktur anggaran DKP.

## 3. Mencatat Transaksi Pemasukan / Pengeluaran

1. Isi tanggal transaksi, pilih akun kas, kategori, jenis (pemasukan/pengeluaran), nominal, dan uraian lengkap.
2. Pastikan angka sudah benar sebelum menyimpan.
3. Sistem menghasilkan nomor transaksi unik secara otomatis.
4. Transaksi baru akan menunggu persetujuan dari pihak berwenang (`finance.approve`, misalnya Pastor Paroki).

## 4. Koreksi Transaksi (Reversal)

- Transaksi yang sudah disetujui **tidak dapat dihapus**.
- Apabila ditemukan kekeliruan setelah persetujuan, segera hubungi Pastor Paroki / Super Admin berwenang untuk melakukan **Reversal** dengan alasan yang jelas, lalu catat ulang transaksi yang benar.

## 5. Laporan dan Kerahasiaan

- Tinjau ringkasan keuangan pada `/dashboard/operasional/laporan`.
- Jangan membagikan tangkapan layar transaksi internal atau data keuangan melalui grup publik.
- Pastikan nomor rekening atau QRIS hanya dipasang pada halaman publik `/persembahan` setelah ada verifikasi resmi tertulis.
