# Arsitektur Dashboard Administrasi (Tahap 4)

- **Layout:** `resources/views/layouts/admin.blade.php` dengan tipografi `Cormorant Garamond` (heading) & `Inter` (body), sidebar collapsible berbasis permission, topbar breadcrumb, dan offcanvas mobile.
- **Keamanan Backend:** Seluruh rute di bawah `/dashboard/*` dilindungi middleware `auth`, `permission:*`, dan `ScopeAccessService` (`Stasi → Wilayah → Lingkungan`) untuk mencegah IDOR lintas wilayah.
- **Audit:** Semua perubahan status pengguna, role, permission set, data umat, keluarga, appointment, dan penolakan akses (`403`) dicatat ke `audit_logs` (*append-only*).
