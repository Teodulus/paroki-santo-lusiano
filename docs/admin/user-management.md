# Manajemen Pengguna, Role & Scope

- **Controller:** `App\Http\Controllers\Admin\UserManagementController`
- **Fitur:** Daftar/pencarian akun, verifikasi & aktivasi/suspend akun, penetapan & pencabutan role beserta `scope_type`/`scope_id`, serta penetapan permission set (`komsos_editor`, `liturgy_coordinator`).
- **Keamanan:** Akun baru dari registrasi mandiri selalu berstatus `pending_verification` + `is_verified = false`. Seluruh perubahan status & hak akses tercatat di `audit_logs`.
