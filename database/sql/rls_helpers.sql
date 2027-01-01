-- =============================================================================
-- Paroki Santo Lusiano — PostgreSQL Row Level Security (RLS) Helpers
-- File referensi Tahap 1 (BELUM dieksekusi ke database production / Supabase)
-- =============================================================================
-- Prinsip Keamanan:
-- 1. Aplikasi Laravel menggunakan role PostgreSQL khusus: `paroki_app_user`
--    (LOGIN, NOSUPERUSER, NOBYPASSRLS, NOCREATEDB, NOCREATEROLE).
-- 2. JANGAN menggunakan `service_role` / `postgres` pada koneksi web harian.
-- 3. Konteks pengguna Laravel disuntikkan via `set_config(..., true)` di dalam
--    DB::transaction() sehingga otomatis terhapus saat COMMIT/ROLLBACK dan
--    aman dipakai bersama Supabase Supavisor Transaction Pooler (port 6543).
-- 4. Fungsi helper membaca tabel relasional `user_roles`, `role_permissions`,
--    `user_permission_sets`, dan `user_permission_overrides` — BUKAN user_metadata.
-- =============================================================================

-- 1. Schema khusus untuk fungsi helper internal RLS
CREATE SCHEMA IF NOT EXISTS app;

-- 2. Contoh pembuatan role runtime non-bypass (ganti kata sandi via secret manager)
-- DO $$
-- BEGIN
--     IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'paroki_app_user') THEN
--         CREATE ROLE paroki_app_user WITH LOGIN PASSWORD '<SET_VIA_SECRET_MANAGER>'
--             NOSUPERUSER NOBYPASSRLS NOCREATEDB NOCREATEROLE;
--     END IF;
-- END
-- $$;

-- 3. Membaca ID pengguna aktif dari transaksi Laravel saat ini
CREATE OR REPLACE FUNCTION app.current_user_id()
RETURNS bigint
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
    SELECT NULLIF(current_setting('app.current_user_id', true), '')::bigint;
$$;

-- 4. Mengecek apakah request saat ini ditandai sebagai publik (tanpa login)
CREATE OR REPLACE FUNCTION app.is_public_context()
RETURNS boolean
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
    SELECT COALESCE(NULLIF(current_setting('app.is_public', true), ''), 'true')::boolean;
$$;

-- 5. Mengecek apakah user aktif memiliki role inti tertentu yang masih berlaku
CREATE OR REPLACE FUNCTION app.has_role(target_role_code text)
RETURNS boolean
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
    SELECT EXISTS (
        SELECT 1
        FROM public.user_roles ur
        JOIN public.roles r ON r.id = ur.role_id
        JOIN public.users u ON u.id = ur.user_id
        WHERE ur.user_id = app.current_user_id()
          AND u.status = 'active'
          AND u.is_verified = true
          AND ur.is_active = true
          AND r.code = target_role_code
          AND (ur.valid_from IS NULL OR ur.valid_from <= NOW())
          AND (ur.valid_until IS NULL OR ur.valid_until >= NOW())
    );
$$;

-- 6. Mengecek izin efektif (Explicit Deny > Role Core ∪ Permission Set)
CREATE OR REPLACE FUNCTION app.has_permission(target_perm_code text, target_scope_type text DEFAULT NULL, target_scope_id text DEFAULT NULL)
RETURNS boolean
LANGUAGE plpgsql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
DECLARE
    uid bigint := app.current_user_id();
BEGIN
    IF uid IS NULL THEN
        RETURN false;
    END IF;

    -- Pastikan akun aktif & terverifikasi
    IF NOT EXISTS (SELECT 1 FROM public.users WHERE id = uid AND status = 'active' AND is_verified = true) THEN
        RETURN false;
    END IF;

    -- Super Admin bypass terkontrol pada level kebijakan izin aplikasi
    IF app.has_role('super_admin') THEN
        RETURN true;
    END IF;

    -- Explicit DENY selalu menang
    IF EXISTS (
        SELECT 1
        FROM public.user_permission_overrides upo
        JOIN public.permissions p ON p.id = upo.permission_id
        WHERE upo.user_id = uid
          AND p.code = target_perm_code
          AND upo.effect = 'deny'
          AND upo.is_active = true
          AND (upo.valid_from IS NULL OR upo.valid_from <= NOW())
          AND (upo.valid_until IS NULL OR upo.valid_until >= NOW())
          AND (target_scope_type IS NULL OR upo.scope_type IS NULL OR upo.scope_type = target_scope_type)
          AND (target_scope_id IS NULL OR upo.scope_id IS NULL OR upo.scope_id = target_scope_id)
    ) THEN
        RETURN false;
    END IF;

    -- Grant dari Role Inti
    IF EXISTS (
        SELECT 1
        FROM public.user_roles ur
        JOIN public.role_permissions rp ON rp.role_id = ur.role_id
        JOIN public.permissions p ON p.id = rp.permission_id
        WHERE ur.user_id = uid
          AND ur.is_active = true
          AND p.code = target_perm_code
          AND (ur.valid_from IS NULL OR ur.valid_from <= NOW())
          AND (ur.valid_until IS NULL OR ur.valid_until >= NOW())
          AND (target_scope_type IS NULL OR ur.scope_type IN ('system', 'parish') OR ur.scope_type = target_scope_type)
          AND (target_scope_id IS NULL OR ur.scope_type IN ('system', 'parish') OR ur.scope_id = target_scope_id)
    ) THEN
        RETURN true;
    END IF;

    -- Grant dari Permission Set (mis. komsos_editor, liturgy_coordinator)
    IF EXISTS (
        SELECT 1
        FROM public.user_permission_sets ups
        JOIN public.permission_set_permissions psp ON psp.permission_set_id = ups.permission_set_id
        JOIN public.permissions p ON p.id = psp.permission_id
        WHERE ups.user_id = uid
          AND ups.is_active = true
          AND p.code = target_perm_code
          AND (ups.valid_from IS NULL OR ups.valid_from <= NOW())
          AND (ups.valid_until IS NULL OR ups.valid_until >= NOW())
          AND (target_scope_type IS NULL OR ups.scope_type IN ('system', 'parish') OR ups.scope_type = target_scope_type)
          AND (target_scope_id IS NULL OR ups.scope_type IN ('system', 'parish') OR ups.scope_id = target_scope_id)
    ) THEN
        RETURN true;
    END IF;

    RETURN false;
END;
$$;

-- 7. Kebijakan append-only untuk audit_logs (dijalankan saat migrasi Tahap 2 di Supabase)
-- ALTER TABLE public.audit_logs ENABLE ROW LEVEL SECURITY;
-- REVOKE UPDATE, DELETE ON public.audit_logs FROM paroki_app_user;
-- CREATE POLICY audit_logs_insert_policy ON public.audit_logs
--     FOR INSERT TO paroki_app_user WITH CHECK (true);
-- CREATE POLICY audit_logs_select_policy ON public.audit_logs
--     FOR SELECT TO paroki_app_user
--     USING (app.has_permission('audit.view'));
