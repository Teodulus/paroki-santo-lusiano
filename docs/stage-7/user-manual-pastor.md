# Panduan Pengguna — Pastor Paroki

**Role Sistem:** `pastor_paroki`  
**Cakupan Akses:** Seluruh paroki (`parish`) untuk pengawasan pastoral, persetujuan sakramen, pengesahan jadwal Misa, persetujuan berita, keuangan, dan Audit Log.

---

## 1. Login dan Dashboard Pastoral

1. Buka `/login` dan masuk dengan akun pribadi Anda.
2. Pada `/dashboard`, Anda dapat melihat ringkasan kondisi paroki, statistik teritorial (6 stasi, 22 wilayah, 86 lingkungan), data umat, serta akses cepat ke tugas persetujuan.

## 2. Verifikasi dan Persetujuan Sakramen

Menu: **Operasional → Sakramen** (`/dashboard/operasional/sakramen`)

1. Buka daftar pengajuan sakramen untuk melihat permohonan berstatus `submitted` atau `under_review`.
2. Klik detail pengajuan untuk memeriksa identitas, catatan Sekretariat, dan dokumen pendukung privat.
3. Ubah status pengajuan sesuai keputusan pastoral:
   - `approved` — disetujui untuk dijadwalkan/diterima.
   - `need_revision` — perlu perbaikan berkas/data.
   - `rejected` — ditolak (wajib menuliskan alasan).
   - `scheduled` / `completed` — penjadwalan dan penyelesaian pelayanan.

## 3. Pengesahan Jadwal Misa

Menu: **Operasional → Jadwal Misa** (`/dashboard/operasional/jadwal-misa`)

- Tinjau draf jadwal Misa (termasuk Misa Bahasa Inggris yang masih berstatus menunggu verifikasi).
- Klik **Terbitkan** (`mass_schedule.verify`) hanya pada jadwal yang telah Anda sahkan agar tampil pada website publik `/jadwal-misa`.

## 4. Persetujuan & Penerbitan Berita

Menu: **Operasional → Berita** (`/dashboard/operasional/berita`)

- Draf artikel yang diajukan oleh Komsos/Editor (`news.create` / `news.review`) **tidak** otomatis tayang ke publik.
- Tinjau isi artikel, kemudian klik **Terbitkan** (`news.publish`) apabila sudah layak dipublikasikan ke `/berita`.

## 5. Persetujuan dan Reversal Keuangan DKP

Menu: **Operasional → Keuangan** (`/dashboard/operasional/keuangan`)

- Anda memiliki hak lihat (`finance.view`) dan hak persetujuan (`finance.approve`).
- Periksa transaksi yang dicatat oleh Bendahara/DKP sebelum menekan **Setujui**.
- Jika ada kesalahan pada transaksi yang sudah diposting, gunakan **Reversal** dengan alasan yang jelas. Transaksi asli tetap tersimpan sebagai jejak audit.

## 6. Pemantauan Laporan, Wilayah, dan Audit Log

- **Direktori Wilayah (`/dashboard/wilayah-paroki/hierarki`):** Akses baca struktur paroki dan pengurus.
- **Data Umat (`/dashboard/umat`):** Akses baca sesuai kebutuhan pastoral.
- **Laporan Operasional (`/dashboard/operasional/laporan`):** Tinjau ringkasan sakramen, kegiatan, keuangan, dan konten.
- **Audit Log (`/dashboard/audit-log`):** Akses baca untuk pengawasan transparansi sistem.
