# Panduan Pengguna — Pengurus Kategorial & Permission Set Khusus

Dokumen ini mencakup:
1. Role **`pengurus_kategorial`** (OMK, BIA/BIR, WKRI, Legio Maria, PDKK, KKS, Paguyuban Adiyuswa, dll.)
2. Permission Set **`komsos_editor`** (Tim Komsos / Editor Berita & Warta)
3. Permission Set **`liturgy_coordinator`** (Koordinator Liturgi)

> [!NOTE]
> Permission set adalah tambahan izin di atas role inti pengguna (bukan role baru) dan tetap mematuhi prinsip *Separation of Duties*.

---

## 1. Pengurus Kategorial (`pengurus_kategorial`)

- **Organisasi (`/dashboard/operasional/organisasi`):** Kelola profil organisasi dan daftar anggota (`organization.manage`, `organization.members.view`) dalam cakupan organisasi yang ditugaskan. Data anggota **tidak** terbuka untuk publik.
- **Kegiatan (`/dashboard/operasional/kegiatan`):** Buat kegiatan organisasi, pantau pendaftaran, dan catat presensi kehadiran.
- **Laporan (`/dashboard/operasional/laporan`):** Tinjau ringkasan yang relevan dengan kegiatan/organisasi Anda.

## 2. Komsos / Editor (`komsos_editor`)

- **Berita & Pengumuman (`/dashboard/operasional/berita`):**
  1. Buat draf berita (`news.create`).
  2. Ajukan draf untuk ditinjau (`news.review`).
  3. **Batasan penting:** Permission set ini **tidak** memberikan izin menerbitkan (`news.publish`). Penerbitan dilakukan oleh Pastor Paroki atau pihak yang diberi wewenang terpisah.
- **Warta Paroki (`/dashboard/operasional/warta`):** Kelola unggahan edisi PDF Warta Paroki (`warta.manage`).
- Pastikan seluruh foto/berita telah mendapat izin publikasi dan tidak memuat data pribadi sensitif umat tanpa persetujuan.

## 3. Koordinator Liturgi (`liturgy_coordinator`)

- **Jadwal Misa (`/dashboard/operasional/jadwal-misa`):**
  1. Tambahkan draf jadwal Misa reguler, harian, hari raya, atau khusus (`mass_schedule.manage`).
  2. **Batasan penting:** Jadwal baru belum tampil di website publik sampai disahkan oleh Pastor Paroki (`mass_schedule.verify`).
  3. Untuk jadwal Misa Bahasa Inggris (Minggu 17.00 WIB / Jumat pertama 18.00 WIB bersama Parish John the Apostle), pastikan status tetap menunggu verifikasi sampai disahkan resmi.
- **Catatan:** Jangan memasukkan nama imam atau rotasi imam fiktif.
