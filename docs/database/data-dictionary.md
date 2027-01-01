# Data Dictionary — Tahap 2

| Tabel | PK | Kolom Kunci & Constraints | Keterangan |
| :--- | :---: | :--- | :--- |
| `location_types` | `uuid` | `code` UK (`main_church`, `stasi`, `chapel`) | Lookup jenis lokasi ibadah |
| `church_locations` | `uuid` | `location_type_id` FK, `code` UK, `verification_status`, soft deletes | 1 Gereja Utama, 6 lokasi Stasi, 4 Kapel |
| `location_coordinates` | `uuid` | `church_location_id` FK UK, `latitude`, `longitude`, `map_url` | Koordinat nullable (`DATA MENUNGGU KONFIRMASI`) |
| `location_contacts` | `uuid` | `church_location_id` FK, `contact_type`, `is_public`, `verification_status` | Kontak resmi lokasi |
| `location_documents` | `uuid` | `church_location_id` FK, `storage_bucket`, `storage_path`, `classification` | Dokumen/peta terkait lokasi |
| `stasi` | `uuid` | `church_location_id` FK, `code` UK, `name` UK | 6 Stasi |
| `wilayah` | `uuid` | `church_location_id` FK, `stasi_id` FK nullable, `code` UK, `name` UK, CHECK parent | 22 Wilayah (10 GU + 12 Stasi) |
| `lingkungan` | `uuid` | `wilayah_id` FK, `number` UK (`1..86`), `code` UK | 86 Lingkungan |
| `people` | `uuid` | `code` UK, `full_name`, `normalized_name`, `possible_duplicate`, `duplicate_group_key` | Master orang (540 record pengurus terpisah) |
| `families` | `uuid` | `family_code` UK, `lingkungan_id` FK | Unit keluarga umat |
| `family_members` | `uuid` | `family_id` FK, `person_id` FK, UNIQUE `(family_id, person_id, relation_type)` | Relasi anggota keluarga |
| `person_contacts` | `uuid` | `person_id` FK, `contact_type`, `is_public` | Kontak pribadi (privat default) |
| `person_addresses` | `uuid` | `person_id` FK, `lingkungan_id` FK nullable, `is_current` | Riwayat domisili historis |
| `organizational_units` | `uuid` | `code` UK, `parent_id` self-FK, `unit_type` | Unit organisasi fleksibel |
| `positions` | `uuid` | `code` UK, `unit_level` (`wilayah`/`lingkungan`) | 10 jabatan baku |
| `appointment_terms` | `uuid` | `code` UK (`2027-2030`), `start_date`, `end_date` | Periode masa bakti |
| `appointments` | `uuid` | `person_id`, `position_id`, `term_id`, `wilayah_id`, `lingkungan_id`, UNIQUE komposit, CHECK tanggal & target | 540 penugasan jabatan |
| `profiles` | `uuid` | `user_id` UK FK→`users.id` (`bigint`), `person_id` UK FK→`people.id` | Profil pengguna aplikasi |
| `role_scopes` | `uuid` | `user_role_id` FK→`user_roles.id` (`bigint`), UNIQUE `(user_role_id, scope_type, scope_id)` | Multi-scope opsional RBAC |
