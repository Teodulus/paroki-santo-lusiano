# Panduan Pengguna — Pengurus Teritorial (Stasi, Wilayah, Lingkungan)

**Role Sistem:** `koordinator_stasi`, `ketua_wilayah`, `ketua_lingkungan`  
**Cakupan Akses:** Terbatas secara otomatis (*scoped access*) hanya pada unit teritorial yang ditugaskan.

---

## 1. Pembatasan Cakupan Data (Scope)

Sistem melindungi data dengan pembatasan otomatis di server:

- **Koordinator Stasi (`stasi`):** Hanya dapat melihat data wilayah, lingkungan, dan umat di dalam **Stasi** tanggung jawabnya.
- **Ketua Wilayah (`wilayah`):** Hanya dapat melihat data lingkungan dan umat di dalam **Wilayah** tanggung jawabnya.
- **Ketua Lingkungan (`lingkungan`):** Hanya dapat melihat data umat di dalam **Lingkungan** tanggung jawabnya.

Jika Anda mencoba membuka URL milik stasi/wilayah/lingkungan lain, sistem akan menolak akses secara otomatis (HTTP 403).

## 2. Melihat Struktur Wilayah dan Data Umat

1. Login melalui `/login`.
2. Buka **Wilayah Paroki** (`/dashboard/wilayah-paroki/hierarki`) untuk meninjau daftar wilayah/lingkungan dalam cakupan Anda.
3. Buka **Data Umat** (`/dashboard/umat`) untuk melihat daftar umat di cakupan Anda (akses baca untuk koordinasi pastoral).
4. Apabila terdapat perubahan data umat atau kepindahan keluarga, laporkan kepada **Sekretariat Paroki** untuk pembaruan resmi.

## 3. Mengelola Kegiatan Teritorial

Menu: **Operasional → Kegiatan** (`/dashboard/operasional/kegiatan`)

- Anda dapat menambahkan kegiatan untuk lingkup stasi/wilayah/lingkungan Anda (sesuai izin `activity.manage`).
- Catat pendaftaran peserta dan lakukan presensi kehadiran melalui fitur **Presensi** pada kegiatan terkait.

## 4. Notifikasi dan Keamanan Akun

- Periksa menu **Notifikasi** (`/dashboard/operasional/notifikasi`) untuk informasi administratif terbaru.
- Jangan membagikan akun/password Anda kepada pengurus lain; setiap pengurus yang ditunjuk dapat meminta akun pribadi melalui Super Admin.
- Jika masa bakti Anda berakhir atau berganti tugas, segera beritahu Sekretariat agar akses dialihkan dengan benar.
