# SOP Administrasi Pelayanan Sakramen

**Proyek:** Sistem Informasi dan Administrasi Paroki Santo Lusiano, Jatiluhur Selatan  
**Masa Bakti:** 2027–2030  
**Versi Dokumen:** 1.0  

> [!IMPORTANT]
> SOP ini mengatur **alur administratif digital** dalam sistem (`/dashboard/operasional/sakramen`). Persyaratan gerejawi, kriteria kelayakan, jadwal pembekalan, serta keputusan penerimaan sakramen sepenuhnya merupakan wewenang **Pastor Paroki / otoritas gerejawi** (*DATA MENUNGGU KONFIRMASI* untuk detail persyaratan resmi masing-masing sakramen).

---

## 1. Pemisahan Wewenang (Administratif vs Pastoral)

- **Administratif (Sekretariat / Admin Sistem):** Menerima input pengajuan, memeriksa kelengkapan berkas, mengelola status alur kerja, menyimpan dokumen privat, dan mencatat penjadwalan sesuai arahan Pastor.
- **Pastoral / Gerejawi (Pastor Paroki & Tim Katekese):** Memberikan verifikasi pastoral, persetujuan penerimaan sakramen, dispensasi jika diperlukan, serta pelaksanaan sakramen.

## 2. Alur Status Pengajuan dalam Sistem

Status yang tersedia pada modul Sakramen:

```text
draft → submitted → under_review → need_revision (opsional)
                                 ↘ approved → scheduled → completed
                                 ↘ rejected (wajib disertai alasan)
                                 ↘ cancelled (wajib disertai alasan)
```

- Setiap perubahan status dicatat pada tabel histori status (`sacrament_status_history`) dan Audit Log.
- Perubahan status ke `rejected` atau `approved` memerlukan izin `sacrament.review`.

## 3. Prosedur untuk Delapan (8) Jenis Pelayanan

### 3.1 Baptis
1. **Input Pengajuan:** Pilih jenis `Baptis`, hubungkan dengan identitas pemohon/umat dan lingkungan yang benar.
2. **Unggah Dokumen Privat:** Unggah formulir dan dokumen persyaratan resmi (*daftar dokumen resmi: DATA MENUNGGU KONFIRMASI*).
3. **Verifikasi Sekretariat:** Periksa keterbacaan berkas dan kelengkapan identitas; ubah status ke `under_review` atau `need_revision`.
4. **Keputusan Pastoral:** Pastor Paroki meninjau dan menetapkan persetujuan (`approved`) atau penolakan beralasan (`rejected`).
5. **Penjadwalan & Penyelesaian:** Setelah tanggal baptis ditetapkan, ubah ke `scheduled`. Setelah selesai, ubah ke `completed` dan simpan dokumen hasil pelayanan di penyimpanan privat.

### 3.2 Komuni Pertama
1. Input pengajuan pada jenis `Komuni Pertama` dengan data calon penerima dan lingkungan.
2. Unggah dokumen pendukung yang ditentukan panitia/sekretariat (*DATA MENUNGGU KONFIRMASI*).
3. Catat verifikasi keikutsertaan pembinaan melalui catatan administratif.
4. Setelah persetujuan Pastor Paroki, jadwalkan dan selesaikan pelayanan di sistem.

### 3.3 Krisma
1. Input pengajuan pada jenis `Krisma` dengan relasi lingkungan dan wilayah yang tepat.
2. Unggah berkas persyaratan (*DATA MENUNGGU KONFIRMASI*).
3. Proses tinjauan administratif dan konfirmasi kesiapan pastoral.
4. Perbarui status ke `scheduled` sesuai jadwal resmi, lalu `completed` setelah penerimaan sakramen.

### 3.4 Katekumen
1. Input pengajuan pada jenis `Katekumen` oleh Sekretariat atau umat pemohon.
2. Unggah dokumen pendaftaran awal secara privat (*persyaratan resmi: DATA MENUNGGU KONFIRMASI*).
3. Gunakan catatan administratif untuk memantau perkembangan masa pembinaan tanpa menuliskan data sensitif berlebihan.
4. Setelah keputusan pastoral Pastor Paroki, lanjutkan ke `approved` → `scheduled` → `completed`.

### 3.5 Persiapan Perkawinan
1. Input pengajuan pada jenis `Perkawinan` jauh hari sebelum rencana tanggal (*batas waktu pendaftaran resmi: DATA MENUNGGU KONFIRMASI*).
2. Unggah seluruh dokumen prasyarat ke penyimpanan privat.
3. Sekretariat memeriksa kelengkapan administratif; hal terkait kanonik/dispensasi diteruskan kepada Pastor Paroki.
4. Hanya setelah persetujuan pastoral (`approved`), pengajuan dapat dijadwalkan (`scheduled`) dan diselesaikan (`completed`).

### 3.6 Pengurapan Orang Sakit
1. Untuk kebutuhan mendesak, segera koordinasikan secara langsung dengan Sekretariat / Pastor Paroki.
2. Catat pengajuan pada jenis `Pengurapan Orang Sakit` dengan data minimal yang diperlukan.
3. Verifikasi lokasi pelayanan dan pastor yang melayani.
4. Setelah pelayanan terlaksana, perbarui status menjadi `completed` untuk arsip pastoral.

### 3.7 Pendaftaran Umat Baru
1. Verifikasi data diri minimal dan lingkungan tempat tinggal menggunakan direktori wilayah resmi.
2. Buat data umat pada menu **Data Umat** (`/dashboard/umat`) dan, jika berkeluarga, hubungkan ke **Data Keluarga** (`/dashboard/keluarga`).
3. Jangan membuat duplikasi identitas jika umat sudah terdaftar sebelumnya.
4. Informasi umat baru bersifat internal dan tidak ditampilkan pada website publik.

### 3.8 Umat Pindahan (Masuk / Keluar)
1. Input pengajuan pada jenis `Pelayanan Umat Pindahan` di modul Sakramen untuk pelacakan surat/administrasi.
2. Untuk pindah **antar-lingkungan internal**, gunakan fitur pindah lingkungan pada modul **Data Keluarga** (`/dashboard/keluarga/{family}/pindah`) agar histori tetap terjaga.
3. Untuk pindah **masuk/keluar paroki**, unggah surat pengantar pada penyimpanan privat.
4. Perbarui status keanggotaan umat hanya setelah verifikasi Sekretariat/Pastor; jangan menghapus histori lama.

## 4. Keamanan Dokumen Sakramen

- Seluruh dokumen **wajib** disimpan pada disk privat (`storage/app/private` lokal / private bucket Supabase Storage produksi).
- Format file dan ukuran dibatasi oleh validasi server (`DocumentStorageService`).
- Pengunduhan hanya dapat dilakukan melalui route terotorisasi (`/dashboard/operasional/sakramen/dokumen/{docId}/unduh`).
- Aktivitas unggah dan unduh tercatat pada Audit Log.
