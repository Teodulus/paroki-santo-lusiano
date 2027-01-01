# Panduan Pengguna — Sekretariat Paroki

**Role Sistem:** `sekretariat`  
**Cakupan Akses:** Administrasi seluruh paroki (`parish`) untuk data umat, keluarga, wilayah, pengurus, sakramen, dokumen privat, kegiatan, dan Warta Paroki.  
**Catatan Batasan:** Sekretariat **tidak** memiliki akses ke modul Keuangan DKP dan **tidak** berwenang mengubah role/izin pengguna.

---

## 1. Mengelola Data Umat dan Keluarga

- **Data Umat (`/dashboard/umat`):**
  1. Gunakan pencarian untuk memastikan umat belum terdaftar sebelumnya.
  2. Klik **Tambah Umat** (`/dashboard/umat/tambah`) untuk membuat data baru dengan nomor identitas internal unik.
  3. Untuk umat yang keluar/meninggal/nonaktif, gunakan tombol **Nonaktifkan** — jangan menghapus riwayat.
- **Data Keluarga (`/dashboard/keluarga`):**
  1. Tambahkan kartu keluarga internal beserta relasi kepala keluarga dan anggota.
  2. Gunakan fitur **Pindah Lingkungan** (`/dashboard/keluarga/{family}/pindah`) jika keluarga berpindah lingkungan di dalam paroki.

## 2. Mengelola Wilayah dan Pengurus

- **Wilayah Paroki (`/dashboard/wilayah-paroki/hierarki`):** Lihat detail 6 stasi, 22 wilayah, dan 86 lingkungan.
- **Pengurus (`/dashboard/pengurus`):** Catat penugasan jabatan baru atau akhiri masa bakti dengan tombol **Akhiri**. Periksa `/dashboard/pengurus/duplikat` jika ada nama yang sama sebelum membuat keputusan verifikasi.

## 3. Administrasi Pengajuan Sakramen dan Dokumen Privat

Menu: **Operasional → Sakramen** (`/dashboard/operasional/sakramen`)

1. Terima atau buat pengajuan baru untuk 7 jenis pelayanan sakramen.
2. Unggah formulir dan berkas persyaratan pada panel dokumen privat.
3. Periksa kelengkapan berkas, lalu perbarui status ke `under_review` atau `need_revision`.
4. Teruskan pengajuan yang lengkap kepada Pastor Paroki untuk persetujuan (`approved`).
5. Unduh dokumen hanya melalui tombol unduh resmi di sistem dan jaga kerahasiaannya.

## 4. Mengelola Kegiatan dan Warta Paroki

- **Kegiatan (`/dashboard/operasional/kegiatan`):** Tambah kegiatan paroki, kelola daftar peserta, dan lakukan presensi kehadiran.
- **Warta Paroki (`/dashboard/operasional/warta`):** Unggah edisi Warta dalam format PDF (periksa ukuran dan kesesuaian isi) lalu terbitkan agar tersedia di halaman publik `/warta-paroki`.

## 5. Notifikasi dan Laporan Operasional

- Periksa **Notifikasi** (`/dashboard/operasional/notifikasi`) secara rutin untuk menindaklanjuti pengajuan sakramen baru atau pembaruan administratif.
- Gunakan **Laporan Operasional** (`/dashboard/operasional/laporan`) untuk meninjau rekap administrasi.
