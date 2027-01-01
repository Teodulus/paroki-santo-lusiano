# Audit Log (Append-Only)

- **Controller:** `App\Http\Controllers\Admin\AuditLogController` (read-only, khusus izin `audit.view`).
- **Immutability:** Model `AuditLog` menolak operasi `updating` dan `deleting` dengan `LogicException`.
- **Sanitasi:** `AuditLogService` membuang field sensitif (`password`, `token`, `secret`, `supabase_secret_key`).
- **Waktu:** Ditampilkan dalam zona waktu `WIB (Asia/Jakarta)`.
