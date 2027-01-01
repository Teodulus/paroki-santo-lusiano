-- =============================================================================
-- Paroki Santo Lusiano — Tahap 5 PostgreSQL RLS Policies (F-RLS-01)
-- STATUS UJI REMOTE: MENUNGGU KONFIRMASI / BELUM DIUJI REMOTE
-- Dijalankan SETELAH migration Tahap 5, rls_helpers.sql, dan rls_stage2_policies.sql
-- =============================================================================

-- 1. Aktifkan RLS pada seluruh tabel operasional Tahap 5
ALTER TABLE public.sacrament_types                     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sacrament_applications              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sacrament_application_status_history ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sacrament_documents                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sacrament_schedules                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.sacrament_records                   ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.mass_types                          ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.mass_schedules                      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.priest_assignments                  ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.liturgy_assignments                 ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.activity_categories                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.activities                          ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.activity_registrations              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.activity_attendances                ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.activity_documents                  ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.organizations                       ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.organization_positions              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.organization_members                ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.organization_appointments           ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.financial_accounts                  ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.transaction_categories              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.financial_transactions              ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.financial_budgets                   ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.budget_realizations                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.financial_documents                 ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.transaction_approvals               ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.news_categories                     ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.news                                ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.news_approvals                      ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.warta_editions                      ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.notifications                       ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.notification_reads                  ENABLE ROW LEVEL SECURITY;

-- 2. Sakramen (privat: hanya pemohon sendiri atau pemegang izin sacrament.view)
CREATE POLICY sacrament_types_read ON public.sacrament_types FOR SELECT USING (is_active = true);
CREATE POLICY sacrament_apps_select ON public.sacrament_applications FOR SELECT USING (
    applicant_user_id = app.current_user_id() OR app.has_permission('sacrament.view')
);
CREATE POLICY sacrament_apps_insert ON public.sacrament_applications FOR INSERT WITH CHECK (
    applicant_user_id = app.current_user_id() OR app.has_permission('sacrament.create')
);
CREATE POLICY sacrament_docs_select ON public.sacrament_documents FOR SELECT USING (
    app.has_permission('sacrament.manage_documents')
    OR EXISTS (
        SELECT 1 FROM public.sacrament_applications a
        WHERE a.id = sacrament_documents.sacrament_application_id
          AND a.applicant_user_id = app.current_user_id()
    )
);

-- 3. Jadwal Misa (publik hanya melihat status published)
CREATE POLICY mass_types_read ON public.mass_types FOR SELECT USING (is_active = true);
CREATE POLICY mass_schedules_public_read ON public.mass_schedules FOR SELECT USING (
    status = 'published' OR app.has_permission('mass_schedule.manage')
);
CREATE POLICY mass_schedules_write ON public.mass_schedules FOR ALL
    USING (app.has_permission('mass_schedule.manage'))
    WITH CHECK (app.has_permission('mass_schedule.manage'));

-- 4. Kegiatan & Organisasi
CREATE POLICY activities_public_read ON public.activities FOR SELECT USING (
    status = 'published' OR app.has_permission('activity.manage')
);
CREATE POLICY organizations_public_read ON public.organizations FOR SELECT USING (
    (is_public = true AND is_active = true) OR app.has_permission('organization.manage')
);
CREATE POLICY org_members_restricted ON public.organization_members FOR SELECT USING (
    app.has_permission('organization.members.view') OR app.has_permission('organization.manage')
);

-- 5. Keuangan DKP (TERTUTUP total bagi non-DKP)
CREATE POLICY fin_accounts_dkp_only ON public.financial_accounts FOR ALL
    USING (app.has_permission('finance.view')) WITH CHECK (app.has_permission('finance.create'));
CREATE POLICY fin_categories_dkp_only ON public.transaction_categories FOR ALL
    USING (app.has_permission('finance.view')) WITH CHECK (app.has_permission('finance.create'));
CREATE POLICY fin_tx_select_dkp ON public.financial_transactions FOR SELECT
    USING (app.has_permission('finance.view'));
CREATE POLICY fin_tx_insert_dkp ON public.financial_transactions FOR INSERT
    WITH CHECK (app.has_permission('finance.create'));
CREATE POLICY fin_tx_update_approve ON public.financial_transactions FOR UPDATE
    USING (app.has_permission('finance.approve')) WITH CHECK (app.has_permission('finance.approve'));
CREATE POLICY fin_docs_dkp_only ON public.financial_documents FOR SELECT
    USING (app.has_permission('finance.view'));
-- Larang DELETE transaksi untuk role runtime (wajib reversal/adjustment)
REVOKE DELETE ON public.financial_transactions FROM paroki_app_user;

-- 6. Berita & Warta (publik hanya melihat status published)
CREATE POLICY news_categories_read ON public.news_categories FOR SELECT USING (is_active = true);
CREATE POLICY news_public_read ON public.news FOR SELECT USING (
    status = 'published' OR app.has_permission('news.create') OR app.has_permission('news.publish')
);
CREATE POLICY warta_public_read ON public.warta_editions FOR SELECT USING (
    status = 'published' OR app.has_permission('warta.manage')
);

-- 7. Notifikasi (hanya milik user aktif atau broadcast NULL)
CREATE POLICY notifications_self_read ON public.notifications FOR SELECT USING (
    user_id = app.current_user_id() OR user_id IS NULL OR app.has_permission('notification.manage')
);
CREATE POLICY notification_reads_self ON public.notification_reads FOR ALL
    USING (user_id = app.current_user_id()) WITH CHECK (user_id = app.current_user_id());
