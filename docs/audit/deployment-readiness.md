# 13. Tinjauan Kesiapan Deployment (`deployment-readiness`)
- **Keputusan Arsitektur (Opsi A):** Hosting **PHP 8.3 Native** untuk Laravel 12 + **Supabase PostgreSQL & Storage** + **Cloudflare Free** (DNS, HTTPS Full Strict, Bypass Cache rute sensitif).
- **Evaluasi Vercel:** Tidak direkomendasikan untuk monolith Laravel (tidak ada runtime PHP resmi, read-only filesystem, tanpa worker queue/scheduler native).
- **Checklist Pra-Produksi (Belum Dieksekusi):**
  - Buat project Supabase khusus *Paroki Santo Lusiano* (`ap-southeast-1`).
  - Jalankan migration + `rls_helpers.sql` + `rls_stage2_policies.sql` + `rls_stage5_policies.sql`.
  - Uji koneksi `paroki_app_user` (`NOBYPASSRLS`) via Supavisor `:6543`.
  - Atur `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, dan Bypass Cache Cloudflare untuk `/login*`, `/dashboard*`, `/api*`.
- **Status Deployment:** **`BELUM DEPLOY (DITUNDA SAMPAI TAHAP 7)`**.
