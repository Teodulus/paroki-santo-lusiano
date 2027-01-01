# 7. Audit Keamanan Penyimpanan Berkas (`storage-security-audit`)
- **Service:** `App\Services\DocumentStorageService`.
- **Perbaikan (`F-SEC-01`):** Ekstensi berkas ditetapkan dari peta MIME whitelist (`pdf`, `jpg`, `png`), bukan `getClientOriginalExtension()`. Uji spoofing `evil.php` dengan MIME `application/pdf` tersimpan sebagai `.pdf`.
- **Proteksi Path Traversal:** `..` dan `\` dibersihkan dari path folder/download; nama unduhan disanitasi `basename()`.
- **Pemisahan Disk:** Dokumen sakramen & bukti transaksi di `storage/app/private`; Warta PDF publik hanya disajikan setelah `status = 'published'`.
- **Status Supabase Storage Signed URL Remote:** **`MENUNGGU KONFIRMASI / BELUM DIUJI REMOTE`**.
