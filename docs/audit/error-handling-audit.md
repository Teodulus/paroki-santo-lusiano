# 12. Audit Penanganan Error & Observability (`error-handling-audit`)
- **Halaman Error Kustom:** `resources/views/errors/403.blade.php` dengan pesan informatif ramah pengguna tanpa stack trace.
- **Pemisahan Log:** `audit_logs` (append-only, sanitized) khusus untuk aktivitas keamanan/administrasi; `storage/logs` untuk log teknis Laravel.
- **Sanitasi:** `AuditLogService` membuang `password`, `password_confirmation`, `secret`, `token`, dan `supabase_secret_key` dari metadata.
- **Status Akhir:** `SELESAI (LOKAL)`.
