# Manajemen Data Umat

- **Controller:** `App\Http\Controllers\Admin\PersonController`
- **Skema:** Menggunakan tabel `people` Tahap 2 + 1 migration additive (`birth_place`, `marital_status`, `membership_status`, `joined_at` — seluruhnya `nullable`).
- **Fitur:** Daftar umat ber-scope, pencarian, filter status, tambah umat (kode internal otomatis `UMT-*`), detail & riwayat jabatan/kontak, edit, dan penonaktifan (riwayat dipertahankan).
- **Privasi:** Data pribadi tidak pernah ditampilkan di website publik. Deteksi nama ganda menandai `possible_duplicate` tanpa menggabung otomatis.
