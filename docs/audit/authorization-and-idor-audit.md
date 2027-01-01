# 4. Audit Otorisasi & IDOR (`authorization-and-idor-audit`)
- **Metode:** Pengujian endpoint backend secara langsung lintas role & lintas scope (`AdminDashboardTest`, `OperationalModulesTest`, `Stage6IntegrationAndSecurityTest`).
- **Perbaikan:** `F-SEC-03` menambahkan `ScopeAccessService` guard pada metode mutasi `PersonController` (`edit`, `update`, `deactivate`) dan `FamilyController` (`addMember`, `moveLingkungan`).
- **Skenario Lulus:**
  - Akun `suspended` & `pending_verification` ditolak saat login.
  - Akses lintas Stasi, Wilayah, dan Lingkungan → `403`.
  - Umat A membuka pengajuan/dokumen sakramen Umat B → `403`.
  - Non-DKP mengakses `/dashboard/operasional/keuangan` → `403`.
  - `komsos_editor` menerbitkan berita sendiri → `403` (SoD `BR-017`).
- **Status Akhir:** **LULUS (LOKAL)**.
