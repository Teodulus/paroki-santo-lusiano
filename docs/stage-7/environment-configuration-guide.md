# 4. Panduan Konfigurasi Environment Produksi (`environment-configuration-guide`)

> **PERINGATAN KEAMANAN WAJIB:**
> - **Jangan pernah** meng-commit file `.env` ke Git.
> - **Jangan pernah** menaruh `SUPABASE_SECRET_KEY` / `service_role` di frontend, JavaScript, atau screenshot laporan.
> - **Wajib** menyetel `APP_DEBUG=false` pada environment produksi.
> - `APP_KEY` wajib dihasilkan melalui `php artisan key:generate` dan disimpan di secret manager hosting.

## Template `.env` Produksi (Gunakan Placeholder!)

```dotenv
APP_NAME="Sistem Informasi Paroki Santo Lusiano"
APP_ENV=production
APP_KEY=<GENERATE_WITH_PHP_ARTISAN_KEY_GENERATE>
APP_DEBUG=false
APP_URL=https://<DOMAIN_RESMI_PAROKI>
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=daily
LOG_LEVEL=warning

# Supabase PostgreSQL — Supavisor Transaction Pooler (:6543)
DB_CONNECTION=pgsql
DB_HOST=<AWS_REGION_POOLER_SUPABASE_HOST>
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=paroki_app_user.<PROJECT_REF>
DB_PASSWORD=<SECRET_DATABASE_PASSWORD>
DB_SSLMODE=require
DB_SEARCH_PATH=public
DB_PGSQL_EMULATE_PREPARES=true

# Supabase Storage (SERVER-SIDE SECRET ONLY)
SUPABASE_URL=<SUPABASE_PROJECT_URL>
SUPABASE_PUBLISHABLE_KEY=<SUPABASE_PUBLISHABLE_KEY>
SUPABASE_SECRET_KEY=<SERVER_SIDE_SECRET_ONLY>
SUPABASE_RLS_CONTEXT_ENABLED=true
SUPABASE_SIGNED_URL_TTL=300
SUPABASE_BUCKET_SACRAMENT=sacrament-documents
SUPABASE_BUCKET_ARCHIVE=internal-archives
SUPABASE_BUCKET_FINANCE=finance-proofs
SUPABASE_BUCKET_PUBLIC=public-media
SUPABASE_BUCKET_WARTA=warta-pdf

# Session, Cache, Queue
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=database

# Email Transaksional Resmi
MAIL_MAILER=smtp
MAIL_HOST=<SMTP_HOST>
MAIL_PORT=587
MAIL_USERNAME=<SMTP_USERNAME>
MAIL_PASSWORD=<SMTP_SECRET_PASSWORD>
MAIL_FROM_ADDRESS=<EMAIL_RESMI_PAROKI>
MAIL_FROM_NAME="${APP_NAME}"
```

## Checklist Validasi Environment Sebelum Go-Live
- [ ] `APP_ENV=production` dan `APP_DEBUG=false`.
- [ ] `APP_URL` menggunakan `https://`.
- [ ] `DB_USERNAME` menggunakan role non-bypass `paroki_app_user`, bukan `postgres` / `service_role`.
- [ ] `DB_SSLMODE=require` dan `DB_PGSQL_EMULATE_PREPARES=true`.
- [ ] `SESSION_SECURE_COOKIE=true` dan `SESSION_ENCRYPT=true`.
- [ ] Tidak ada file `.env` atau secret di dalam `git status` maupun `public/build/`.
