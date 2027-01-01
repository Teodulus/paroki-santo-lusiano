# Modul Keuangan DKP (`financial-management`)
- Akun kas, kategori pemasukan/pengeluaran, transaksi bernomor unik (`TRX-YYYYMM-*`), persetujuan (`finance.approve`), dan **reversal/adjustment** (`REV-YYYYMM-*`) tanpa menghapus transaksi terposting.
- Tertutup total bagi pengguna tanpa izin `finance.view`. Tidak ada angka keuangan fiktif yang di-seed.
