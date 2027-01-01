# Manajemen Data Keluarga

- **Controller:** `App\Http\Controllers\Admin\FamilyController`
- **Model:** `Family`, `FamilyMember`, `PersonAddress`, `PersonContact` (memakai tabel Tahap 2 tanpa duplikasi).
- **Fitur:** Daftar keluarga ber-scope, tambah keluarga (`KEL-*`), tambah anggota keluarga dengan relasi (`head`, `spouse`, `child`, `parent`, `other`), dan pindah lingkungan dengan pencatatan audit log.
