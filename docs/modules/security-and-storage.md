# Keamanan & Penyimpanan Dokumen (`security-and-storage`)
- Abstraksi `DocumentStorageService` memisahkan dokumen privat (`storage/app/private` lokal / private bucket Supabase) dan PDF publik (`warta`).
- Validasi whitelist MIME, batas ukuran, nama UUID acak, otorisasi server sebelum download, dan audit log.
- Status integrasi Supabase Storage & RLS remote: **`MENUNGGU KONFIRMASI`**.
