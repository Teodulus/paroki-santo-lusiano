# Panduan Pengguna — Super Admin

**Role Sistem:** `super_admin`  
**Cakupan Akses:** Sistem penuh (`system`), seluruh modul, pengguna, role, permission set, audit log, dan pengaturan.

> [!CAUTION]
> Hak akses Super Admin sangat tinggi. Gunakan akun ini hanya untuk tugas administratif teknis, **jangan** digunakan untuk pekerjaan harian apabila akun peran lain sudah memadai, dan seluruh tindakan Anda tercatat pada Audit Log.

---

## 1. Login dan Ringkasan Dashboard

1. Buka `/login` dan masuk menggunakan akun pribadi Anda.
2. Setelah login, Anda diarahkan ke `/dashboard` yang menampilkan statistik menyeluruh: jumlah stasi (6), wilayah (22), lingkungan (86), appointment pengurus (540), data umat, keluarga, dan pengguna.

## 2. Manajemen Pengguna, Role, dan Permission Set

Menu: **Manajemen Pengguna** (`/dashboard/pengguna`)

1. **Verifikasi & Status Akun:** Buka detail pengguna → ubah status (`active` / `inactive` / `suspended`) sesuai hasil verifikasi identitas.
2. **Menetapkan Role Inti:** Pilih salah satu dari 10 role inti dan tentukan *scope* (misalnya `stasi`, `wilayah`, `lingkungan`, `organization`, atau `parish`) bila diperlukan.
3. **Mencabut Role:** Gunakan tombol **Cabut** pada penugasan role yang tidak lagi berlaku (aksi tercatat di Audit Log).
4. **Menetapkan Permission Set:** Tambahkan `komsos_editor` atau `liturgy_coordinator` hanya kepada pengguna yang bertugas, tanpa menggantikan role inti mereka.

## 3. Pengawasan Master Wilayah dan Pengurus

- **Wilayah Paroki (`/dashboard/wilayah-paroki/hierarki`):** Pantau struktur 1 Gereja Utama, 6 Stasi, 22 Wilayah, dan 86 Lingkungan. Jangan mengubah nama atau relasi resmi tanpa persetujuan pimpinan paroki.
- **Manajemen Pengurus (`/dashboard/pengurus`):** Tinjau penugasan masa bakti 2027–2030 dan halaman deteksi nama ganda (`/dashboard/pengurus/duplikat`). **Jangan** menggabungkan dua record orang secara otomatis hanya karena nama sama.

## 4. Pemantauan Audit Log

Menu: **Audit Log** (`/dashboard/audit-log`)

- Tinjau secara rutin aktivitas login gagal, perubahan status akun, penetapan/pencabutan role, perubahan data umat, dokumen sakramen, serta persetujuan/reversal keuangan.
- Audit Log bersifat *append-only* (tidak dapat diubah atau dihapus).

## 5. Pengaturan Sistem

Menu: **Pengaturan** (`/dashboard/pengaturan`)

- Periksa informasi dasar sistem dan status konfigurasi.
- Perubahan variabel lingkungan (`.env`), migrasi database, atau kredensial Supabase hanya boleh dilakukan melalui prosedur deployment resmi, bukan lewat antarmuka pengguna.

## 6. Pengawasan Modul Operasional

Super Admin dapat membuka seluruh modul di bawah `/dashboard/operasional/*` (Sakramen, Jadwal Misa, Kegiatan, Organisasi, Keuangan DKP, Berita, Warta, Notifikasi, Laporan Operasional). Untuk menjaga *Separation of Duties*, hindari mencatat sekaligus menyetujui transaksi keuangan sendiri kecuali darurat yang terdokumentasi.
