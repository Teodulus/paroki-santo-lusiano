# SOP Keamanan Informasi dan Privasi Data

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

---

## 1. Tujuan

Melindungi kerahasiaan, keutuhan, dan ketersediaan data pribadi umat, dokumen sakramen, transaksi keuangan DKP, serta akun pengurus Paroki Santo Lusiano.

## 2. Pengelolaan Akun Pengguna

1. **Akun Pribadi:** Setiap pengurus, staf sekretariat, anggota DKP, dan pengguna internal wajib menggunakan **akun pribadi** masing-masing.
2. **Larangan Berbagi Password:** Dilarang keras meminjamkan, membagikan, atau menuliskan kata sandi pada kertas, grup obrolan, email, maupun tangkapan layar.
3. **Kata Sandi Kuat:** Gunakan minimal 12 karakter kombinasi huruf besar, huruf kecil, angka, dan simbol yang tidak mudah ditebak.
4. **Prinsip Hak Akses Minimal (*Least Privilege*):** Pengguna hanya diberikan role, permission set, dan *scope* wilayah/organisasi yang benar-benar dibutuhkan untuk tugasnya.
5. **Larangan Pemberian Role Otomatis:** Pengguna yang mendaftar sendiri melalui `/register` tidak boleh langsung memperoleh akses administratif. Verifikasi identitas wajib dilakukan oleh Admin/Sekretariat sebelum penetapan role.

## 3. Penonaktifan Akun Pengurus (Offboarding)

Saat seorang pengurus selesai masa bakti, mengundurkan diri, berpindah wilayah, atau tidak lagi bertugas:

1. **Segera** ubah status akun menjadi nonaktif atau cabut role/permission set terkait melalui `/dashboard/pengguna`.
2. Akhiri *appointment* jabatan melalui `/dashboard/pengurus` dengan mengisi tanggal selesai masa bakti — **jangan menghapus histori kepengurusan**.
3. Pastikan pencabutan akses tercatat pada Audit Log.
4. Jika pengurus yang keluar pernah memegang akses teknis server/Supabase/Cloudflare, lakukan rotasi kunci/password terkait pada hari yang sama.

## 4. Perlindungan Dokumen Privat

1. Dokumen sakramen (formulir, surat pengantar, berkas persyaratan, dokumen hasil pelayanan) dan bukti transaksi keuangan **wajib** disimpan pada penyimpanan privat (`storage/app/private` lokal atau private bucket Supabase Storage di produksi).
2. Dokumen privat **dilarang** dibagikan melalui tautan publik permanen.
3. Unduhan dokumen privat harus melalui validasi otorisasi backend (`DocumentStorageService` / *signed URL* berumur pendek di produksi).
4. Perangkat yang digunakan untuk mengunduh dokumen umat (komputer sekretariat/laptop pengurus) harus dikunci layar saat ditinggalkan dan file sementara dibersihkan secara berkala.

## 5. Tata Kelola Audit Log

1. Audit Log (`/dashboard/audit-log`) bersifat **append-only** (hanya tambah, tidak dapat diubah atau dihapus melalui aplikasi).
2. Akses baca Audit Log dibatasi hanya bagi role dengan izin `audit.view` (Super Admin dan Pastor Paroki).
3. Sistem dilarang mencatat kata sandi, token sesi, API key, atau isi lengkap dokumen pribadi di dalam log.
4. Tinjau Audit Log secara berkala untuk mendeteksi percobaan login gagal berulang, perubahan role/scope tidak wajar, atau aktivitas di luar jam operasional.

## 6. Penanganan Insiden dan Dugaan Kebocoran Data

Apabila ditemukan dugaan akses tidak sah, akun diretas, perangkat hilang, atau kebocoran data:

1. **Isolasi (0–1 jam):** Nonaktifkan akun terdampak dan cabut sesi/akses terkait.
2. **Eskalasi:** Laporkan segera kepada Super Admin, Administrator Teknis, dan Pastor Paroki.
3. **Investigasi:** Periksa Audit Log, log Laravel, dan log akses web server untuk mengetahui ruang lingkup data yang mungkin terdampak.
4. **Pemulihan:** Lakukan rotasi kredensial/secret yang relevan (termasuk `APP_KEY` atau kredensial DB/Storage bila terbukti bocor).
5. **Dokumentasi & Tindak Lanjut:** Catat kronologi, dampak, dan langkah pencegahan. Koordinasikan pemberitahuan kepada pihak terdampak atau keuskupan bila diperlukan sesuai kebijakan perlindungan data yang berlaku.

## 7. Prinsip Privasi dan Retensi Data

1. Kumpulkan hanya data pribadi yang benar-benar diperlukan untuk pelayanan pastoral dan administrasi paroki.
2. Jangan menampilkan data pribadi umat (nomor telepon pribadi, alamat lengkap keluarga, riwayat sakramen, transaksi keuangan) pada website publik.
3. Jadwal retensi resmi untuk arsip sakramen, dokumen keuangan, dan data umat mengikuti kebijakan gerejawi dan peraturan yang disahkan paroki/keuskupan (*DATA MENUNGGU KONFIRMASI* untuk durasi retensi spesifik per jenis arsip).
