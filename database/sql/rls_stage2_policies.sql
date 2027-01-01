-- =============================================================================
-- Paroki Santo Lusiano — Tahap 2 PostgreSQL RLS Policies
-- File siap eksekusi ke Supabase PostgreSQL SETELAH migration Tahap 1 & 2
-- serta `database/sql/rls_helpers.sql` dijalankan oleh role migrasi.
-- STATUS EKSEKUSI REMOTE: MENUNGGU KONFIRMASI (BELUM dieksekusi ke Supabase).
-- =============================================================================
-- Ketentuan:
-- 1. Gunakan role aplikasi non-bypass `paroki_app_user` (NOBYPASSRLS).
-- 2. JANGAN gunakan service_role untuk melewati RLS pada query aplikasi normal.
-- 3. Seluruh query wajib berjalan di dalam DB::transaction() bersama
--    `SELECT set_config('app.current_user_id', $1, true)`.
--    AMAN untuk Supavisor Transaction Pooler (port 6543).
-- =============================================================================

-- Helper: apakah user aktif dapat mengakses wilayah tertentu
CREATE OR REPLACE FUNCTION app.can_access_wilayah(target_wilayah_id uuid)
RETURNS boolean
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
    SELECT
        app.has_role('super_admin')
        OR app.has_permission('territorial.manage')
        OR app.has_role('pastor_paroki')
        OR app.has_role('sekretariat')
        OR EXISTS (
            SELECT 1 FROM public.user_roles ur
            JOIN public.roles r ON r.id = ur.role_id
            WHERE ur.user_id = app.current_user_id()
              AND ur.is_active = true
              AND (ur.valid_from IS NULL OR ur.valid_from <= NOW())
              AND (ur.valid_until IS NULL OR ur.valid_until >= NOW())
              AND (
                  (r.code = 'ketua_wilayah' AND ur.scope_type = 'wilayah' AND ur.scope_id = target_wilayah_id::text)
                  OR (
                      r.code = 'koordinator_stasi'
                      AND ur.scope_type = 'stasi'
                      AND EXISTS (
                          SELECT 1 FROM public.wilayah w
                          WHERE w.id = target_wilayah_id AND w.stasi_id::text = ur.scope_id
                      )
                  )
              )
        );
$$;

-- Helper: apakah user aktif dapat mengakses lingkungan tertentu
CREATE OR REPLACE FUNCTION app.can_access_lingkungan(target_lingkungan_id uuid)
RETURNS boolean
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, app, pg_temp
AS $$
    SELECT
        app.has_role('super_admin')
        OR app.has_permission('territorial.manage')
        OR app.has_role('pastor_paroki')
        OR app.has_role('sekretariat')
        OR EXISTS (
            SELECT 1 FROM public.lingkungan l
            WHERE l.id = target_lingkungan_id
              AND (
                  app.can_access_wilayah(l.wilayah_id)
                  OR EXISTS (
                      SELECT 1 FROM public.user_roles ur
                      JOIN public.roles r ON r.id = ur.role_id
                      WHERE ur.user_id = app.current_user_id()
                        AND ur.is_active = true
                        AND r.code = 'ketua_lingkungan'
                        AND ur.scope_type = 'lingkungan'
                        AND ur.scope_id = l.id::text
                        AND (ur.valid_from IS NULL OR ur.valid_from <= NOW())
                        AND (ur.valid_until IS NULL OR ur.valid_until >= NOW())
                  )
              )
        );
$$;

-- Aktifkan RLS pada tabel Tahap 2
ALTER TABLE public.location_types        ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.church_locations      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.location_coordinates  ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.location_contacts     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.location_documents    ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.stasi                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.wilayah               ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.lingkungan            ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.people                ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.families              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.family_members        ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.person_contacts       ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.person_addresses      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.organizational_units  ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.positions             ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.appointment_terms     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.appointments          ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.profiles              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.role_scopes           ENABLE ROW LEVEL SECURITY;

-- 1. Publik hanya boleh membaca struktur wilayah aktif
CREATE POLICY loc_types_public_read ON public.location_types FOR SELECT USING (is_active = true);
CREATE POLICY church_loc_public_read ON public.church_locations FOR SELECT USING (is_active = true AND (verification_status = 'verified' OR app.has_permission('territorial.view')));
CREATE POLICY loc_coords_public_read ON public.location_coordinates FOR SELECT USING (verification_status = 'verified' OR app.has_permission('territorial.view'));
CREATE POLICY loc_contacts_public_read ON public.location_contacts FOR SELECT USING ((is_public = true AND verification_status = 'verified') OR app.has_permission('territorial.view'));
CREATE POLICY loc_docs_auth_read ON public.location_documents FOR SELECT USING (classification = 'public' OR app.has_permission('territorial.manage'));

CREATE POLICY stasi_public_read ON public.stasi FOR SELECT USING (is_active = true);
CREATE POLICY wilayah_public_read ON public.wilayah FOR SELECT USING (is_active = true);
CREATE POLICY lingkungan_public_read ON public.lingkungan FOR SELECT USING (is_active = true);

-- Pengelolaan master wilayah hanya untuk izin territorial.manage
CREATE POLICY stasi_manage_write ON public.stasi FOR ALL USING (app.has_permission('territorial.manage')) WITH CHECK (app.has_permission('territorial.manage'));
CREATE POLICY wilayah_manage_write ON public.wilayah FOR ALL USING (app.has_permission('territorial.manage')) WITH CHECK (app.has_permission('territorial.manage'));
CREATE POLICY lingkungan_manage_write ON public.lingkungan FOR ALL USING (app.has_permission('territorial.manage')) WITH CHECK (app.has_permission('territorial.manage'));

-- 2. Data pribadi (people, families, contacts, addresses) TERTUTUP untuk publik
CREATE POLICY people_scoped_select ON public.people FOR SELECT USING (
    app.has_permission('parishioners.view')
    OR EXISTS (
        SELECT 1 FROM public.appointments a
        WHERE a.person_id = people.id
          AND (
              (a.wilayah_id IS NOT NULL AND app.can_access_wilayah(a.wilayah_id))
              OR (a.lingkungan_id IS NOT NULL AND app.can_access_lingkungan(a.lingkungan_id))
          )
    )
);
CREATE POLICY people_manage_write ON public.people FOR ALL USING (app.has_permission('parishioners.manage')) WITH CHECK (app.has_permission('parishioners.manage'));

CREATE POLICY families_scoped_select ON public.families FOR SELECT USING (app.can_access_lingkungan(lingkungan_id) AND app.has_permission('parishioners.view'));
CREATE POLICY families_manage_write ON public.families FOR ALL USING (app.has_permission('parishioners.manage')) WITH CHECK (app.has_permission('parishioners.manage'));

CREATE POLICY family_members_scoped_select ON public.family_members FOR SELECT USING (
    EXISTS (SELECT 1 FROM public.families f WHERE f.id = family_members.family_id AND app.can_access_lingkungan(f.lingkungan_id))
    AND app.has_permission('parishioners.view')
);
CREATE POLICY person_contacts_restricted ON public.person_contacts FOR SELECT USING (app.has_permission('parishioners.manage') OR is_public = true);
CREATE POLICY person_addresses_restricted ON public.person_addresses FOR SELECT USING (app.has_permission('parishioners.manage') OR (lingkungan_id IS NOT NULL AND app.can_access_lingkungan(lingkungan_id) AND app.has_permission('parishioners.view')));

-- 3. Kepengurusan & appointments
CREATE POLICY org_units_read ON public.organizational_units FOR SELECT USING (is_active = true);
CREATE POLICY positions_read ON public.positions FOR SELECT USING (is_active = true);
CREATE POLICY terms_read ON public.appointment_terms FOR SELECT USING (true);
CREATE POLICY appointments_scoped_select ON public.appointments FOR SELECT USING (
    (wilayah_id IS NOT NULL AND app.can_access_wilayah(wilayah_id))
    OR (lingkungan_id IS NOT NULL AND app.can_access_lingkungan(lingkungan_id))
    OR app.has_permission('territorial.manage')
);
CREATE POLICY appointments_manage_write ON public.appointments FOR ALL USING (app.has_permission('territorial.manage')) WITH CHECK (app.has_permission('territorial.manage'));

-- 4. Profiles & Role Scopes
CREATE POLICY profiles_self_or_admin ON public.profiles FOR SELECT USING (user_id = app.current_user_id() OR app.has_permission('users.manage'));
CREATE POLICY profiles_self_update ON public.profiles FOR UPDATE USING (user_id = app.current_user_id() OR app.has_permission('users.manage')) WITH CHECK (user_id = app.current_user_id() OR app.has_permission('users.manage'));
CREATE POLICY role_scopes_admin_only ON public.role_scopes FOR ALL USING (app.has_permission('roles.assign')) WITH CHECK (app.has_permission('roles.assign'));
