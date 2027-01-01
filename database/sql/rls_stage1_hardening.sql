-- =============================================================================
-- Paroki Santo Lusiano — Stage 1 RLS Hardening (Temuan Staging Supabase)
-- Menutup akses PostgREST (anon / authenticated) ke 16 tabel auth, session,
-- cache, jobs, dan RBAC internal Laravel, sambil tetap mengizinkan runtime
-- role khusus `paroki_app_user` bekerja normal.
-- =============================================================================

ALTER TABLE public.users                     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.password_reset_tokens     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sessions                  ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.cache                     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.cache_locks               ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.jobs                      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.job_batches               ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.failed_jobs               ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.roles                     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.permissions               ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.role_permissions          ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.permission_sets           ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.permission_set_permissions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.user_roles                ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.user_permission_sets      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.user_permission_overrides ENABLE ROW LEVEL SECURITY;

-- Policy khusus runtime Laravel (`paroki_app_user`); role `anon`/`authenticated`
-- Data API Supabase otomatis tertolak (deny-by-default).
CREATE POLICY users_app_runtime          ON public.users                     FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY pwd_reset_app_runtime      ON public.password_reset_tokens     FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY sessions_app_runtime       ON public.sessions                  FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY cache_app_runtime          ON public.cache                     FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY cache_locks_app_runtime    ON public.cache_locks               FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY jobs_app_runtime           ON public.jobs                      FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY job_batches_app_runtime    ON public.job_batches               FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY failed_jobs_app_runtime    ON public.failed_jobs               FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY roles_app_runtime          ON public.roles                     FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY permissions_app_runtime    ON public.permissions               FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY role_perms_app_runtime     ON public.role_permissions          FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY perm_sets_app_runtime      ON public.permission_sets           FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY perm_set_perms_app_runtime ON public.permission_set_permissions FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY user_roles_app_runtime     ON public.user_roles                FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY user_perm_sets_app_runtime ON public.user_permission_sets      FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
CREATE POLICY user_overrides_app_runtime ON public.user_permission_overrides FOR ALL TO paroki_app_user USING (true) WITH CHECK (true);
