# Matriks Hak Akses (RBAC) Dashboard Tahap 4

- **10 Role Inti:** `super_admin`, `pastor_paroki`, `sekretariat`, `bendahara_dkp`, `koordinator_stasi`, `ketua_wilayah`, `ketua_lingkungan`, `pengurus_kategorial`, `umat`, `pengunjung_publik`.
- **2 Permission Set Tambahan:** `komsos_editor` (CMS, tanpa approve/publish strategis) dan `liturgy_coordinator` (jadwal Misa/imam/petugas sesuai scope).
- **Resolusi Scope Hierarkis:** Ditangani oleh `App\Services\ScopeAccessService` (`stasi` mencakup `wilayah` dan `lingkungan` di bawahnya; `wilayah` mencakup `lingkungan` di bawahnya).
- **Prinsip:** Default deny, explicit deny selalu menang, dan tidak ada pengubahan role tanpa izin `roles.assign`.
