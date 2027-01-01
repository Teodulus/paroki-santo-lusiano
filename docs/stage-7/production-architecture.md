# 3. Rancangan Arsitektur Produksi (`production-architecture`)

```mermaid
flowchart TB
    USR["Pengguna\n(Publik, Umat, Pengurus, DKP, Sekretariat)"]
    BRW["Browser Modern\n(Desktop / Tablet / Smartphone)"]
    CF["Cloudflare Free\n(DNS, HTTPS Full Strict,\nWAF Dasar, Cache Aset Statis Saja)"]
    NGX["Web Server / Hosting PHP 8.3 Native\n(Nginx + PHP-FPM 8.3)"]
    LAR["Aplikasi Laravel 12\n(Auth Native, RBAC, ScopeAccessService,\nAddSecurityHeaders, SetPostgresRlsContext)"]
    WRK["Queue Worker & Scheduler\n(Supervisor + Cron schedule:run)"]
    DB[("Supabase PostgreSQL\n(Supavisor Pooler :6543, SSL,\nRLS Aktif, Role paroki_app_user)")]
    ST[("Supabase Storage\n(Private Bucket: Sakramen/Keuangan\nPublic Bucket: Warta/Media Terbit)")]
    MAIL["Layanan Email / SMTP Resmi"]
    BKP["Backup Terenkripsi\n(DB + Storage + Config + Repo)"]
    MON["Monitoring & Logging\n(Uptime + Laravel Logs + Audit Log)"]

    USR --> BRW --> CF --> NGX --> LAR
    LAR --> DB
    LAR --> ST
    LAR --> MAIL
    WRK --> LAR
    DB --> BKP
    ST --> BKP
    LAR --> MON
    WRK --> MON
```

## Alur Pemrosesan Request (End-to-End)
1. Pengguna mengakses domain paroki melalui browser.
2. **DNS Cloudflare Free** mengarahkan request ke origin hosting PHP 8.3 native.
3. Cloudflare menangani TLS/HTTPS dan proteksi dasar (*WAF*, DDoS). **Rute login, dashboard, API, data umat, sakramen, dan dokumen wajib *Bypass Cache*.**
4. **Nginx + PHP-FPM 8.3** meneruskan request ke aplikasi **Laravel 12**.
5. Middleware Laravel memeriksa `AddSecurityHeaders`, **autentikasi**, **RBAC**, **`ScopeAccessService`**, dan menyuntikkan konteks identitas `SET LOCAL` ke PostgreSQL (`SetPostgresRlsContext`).
6. Query dieksekusi ke **Supabase PostgreSQL** menggunakan role `paroki_app_user` (`NOBYPASSRLS`) via Transaction Pooler `:6543`.
7. Dokumen privat (`sacrament-documents`, `finance-proofs`, `internal-archives`) hanya diakses setelah otorisasi server melalui **signed URL berumur pendek**.
8. Seluruh aktivitas penting dicatat ke `audit_logs` (*append-only*), sedangkan error teknis dicatat ke `storage/logs` dan sistem monitoring.

> **Catatan Keamanan:** Cloudflare adalah lapisan pertahanan perimeter tambahan dan **tidak pernah menggantikan** autentikasi, otorisasi RBAC, `ScopeAccessService`, validasi input, maupun RLS di Laravel dan PostgreSQL.
