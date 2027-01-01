# 3. Audit Keamanan Aplikasi (`security-audit`)
- **Referensi:** OWASP Top 10 & ASVS (autentikasi, otorisasi, input, headers, dependency audit).
- **Perbaikan yang Diterapkan:**
  - `F-SEC-01` (High): Ekstensi penyimpanan berkas di `DocumentStorageService` kini dipetakan ketat dari MIME whitelist (`application/pdf → pdf`, `image/jpeg → jpg`, `image/png → png`) dengan sanitasi `basename()` dan blokir `..`.
  - `F-SEC-02` (Medium): Ditambahkan middleware global `AddSecurityHeaders` (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, dan `Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none';`).
- **Audit Dependensi:**
  - `composer audit`: **No security vulnerability advisories found.**
  - `npm audit --audit-level=moderate`: **found 0 vulnerabilities.**
- **Status Akhir:** `SELESAI (LOKAL)`.
