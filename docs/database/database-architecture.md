# Arsitektur Database — Paroki Santo Lusiano (Tahap 2)

- **DBMS Utama:** Supabase PostgreSQL (Transaction Pooler Supavisor `:6543`, `sslmode=require`, `PDO::ATTR_EMULATE_PREPARES=true`).
- **ORM & Migration:** Laravel 12 Eloquent ORM & Migrations (kompatibel lintas PostgreSQL & SQLite untuk unit test dasar).
- **Normalisasi:** Minimal 3NF — pemisahan master orang (`people`), keluarga (`families`), kontak (`person_contacts`), alamat (`person_addresses`), lokasi (`church_locations`), hierarki teritorial (`stasi`, `wilayah`, `lingkungan`), dan kepengurusan (`appointments`).
- **Strategi Primary Key:** Seluruh entitas domain Tahap 2 memakai **UUID**. Foreign key ke tabel autentikasi Tahap 1 (`users`, `user_roles`) tetap memakai **`bigint`** agar migration Tahap 1 tidak perlu dirombak.
- **Prinsip Data:** Tidak menggunakan nama orang atau nama wilayah sebagai primary/foreign key. Tidak menggabungkan record `people` secara otomatis berdasarkan kesamaan nama.
