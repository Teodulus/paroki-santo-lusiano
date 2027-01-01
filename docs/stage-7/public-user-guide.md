# Panduan Pengguna — Umat dan Pengunjung Publik

**Role Sistem:** `pengunjung_publik` (tanpa login) dan `umat` (dengan akun terverifikasi).

---

## 1. Untuk Pengunjung Publik (Tanpa Login)

Seluruh informasi resmi yang telah diverifikasi dapat diakses langsung melalui website publik:

- **Beranda (`/`)**: Akses cepat jadwal Misa, pencarian lingkungan, informasi sakramen, berita, dan Warta Paroki.
- **Profil Paroki (`/profil/{slug}`)**: Sejarah, Santo Pelindung, Visi & Misi, Arah Dasar Pastoral, DPP, dan DKP (*bagian yang belum diverifikasi bertanda `DATA MENUNGGU KONFIRMASI`*).
- **Jadwal Misa (`/jadwal-misa`)**: Filter jadwal Misa di Gereja Utama, 6 Stasi, 4 Kapel, serta informasi **English Mass** (`/jadwal-misa/english-mass`). Hanya jadwal yang sudah disahkan yang ditampilkan.
- **Direktori Wilayah (`/wilayah-paroki/stasi`, `/wilayah`, `/lingkungan`, `/peta`)**: Jelajahi struktur 6 Stasi, 22 Wilayah, dan 86 Lingkungan.
- **Cari Lingkungan Saya (`/wilayah-paroki/cari-lingkungan`)**: Cari lingkungan berdasarkan nama lingkungan, wilayah, stasi, atau kata kunci. Jika pemetaan alamat/cluster belum tersedia, sistem akan mengarahkan Anda menghubungi Sekretariat Paroki.
- **Informasi Pelayanan Sakramen (`/sakramen`)**: Ringkasan 7 jenis pelayanan sakramen.
- **Komunitas Kategorial (`/komunitas`)**: Informasi OMK, BIA/BIR, WKRI, Legio Maria, PDKK, KKS, Paguyuban Adiyuswa, dan lainnya.
- **Berita (`/berita`) & Warta Paroki (`/warta-paroki`)**: Baca artikel resmi dan unduh edisi PDF Warta yang sudah diterbitkan.
- **Persembahan (`/persembahan`) & Kontak (`/kontak`)**: Informasi resmi donasi dan kontak sekretariat.

## 2. Untuk Umat Terdaftar (Dengan Login)

1. Anda dapat membuat akun melalui `/register`. Akun baru **tidak** otomatis memperoleh hak akses administratif dan menunggu verifikasi bila diperlukan.
2. Setelah masuk di `/login`, Anda dapat membuka `/dashboard` dengan akses terbatas:
   - **Profil Pribadi** (`profile.self.manage`).
   - **Pengajuan Sakramen Pribadi/Keluarga** (`/dashboard/operasional/sakramen` — `sacrament.create` / `sacrament.apply_self`) dan melihat status pengajuan **milik Anda sendiri** saja.
   - **Pendaftaran Kegiatan** (`/dashboard/operasional/kegiatan`).
   - **Notifikasi** (`/dashboard/operasional/notifikasi`).
3. Anda **tidak** dapat melihat data umat lain, pengajuan sakramen orang lain, dokumen orang lain, maupun data keuangan DKP.

## 3. Aksesibilitas Ramah Lansia

- Website menggunakan ukuran huruf yang mudah dibaca (*Inter* untuk teks isi, *Cormorant Garamond* untuk judul) dan kontras tinggi di atas latar Warm Ivory (`#F3EDE0`).
- Pada perangkat ponsel, buka menu navigasi melalui tombol menu di kanan atas layar.
- Anda dapat memperbesar tampilan layar langsung dari pengaturan browser (`Ctrl` + `+` di komputer atau *zoom* di ponsel).
