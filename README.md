# Sistem Informasi dan Manajemen Paroki Santo Lusiano

**Jatiluhur Selatan | Periode Kepengurusan 2027–2030**

Platform web terintegrasi yang terdiri atas **Website Publik** dan **Sistem Administrasi Internal** berdasarkan **SRS Paroki Santo Lusiano versi 1.0**.

> **Status Proyek:** Tahap 1 (Fondasi Sistem) selesai dibangun secara lokal. Siap direview sebelum masuk **Tahap 2 (Database Design, ERD, Migration & Master Data)**.

---

## Arsitektur Teknologi (Opsi A — Disetujui)

- **Backend:** Laravel 12 (`PHP 8.3`) — berjalan pada hosting PHP 8.3 native.
- **Database & Storage:** Supabase PostgreSQL (Transaction Pooler `:6543`) + Supabase Storage (private bucket + signed URL).
- **Frontend:** HTML5, CSS3 (**Minimal Neo-Brutalism** + Palet Kaca Patri Resmi), JavaScript, **Bootstrap 5**, **Bootstrap Icons**.
- **Autentikasi & Otorisasi:** Laravel Native Authentication + **RBAC 10 Role Inti** + **Permission Set Modular** (`komsos_editor`, `liturgy_coordinator`) + konteks **PostgreSQL RLS** (`set_config(..., true)` / `SET LOCAL`).
- **Source Control:** GitHub (`main` = production, `develop` = development, `feature/*` = fitur).
- **DNS & Perlindungan Dasar:** Cloudflare Free (*Bypass Cache* wajib untuk `/login*`, `/dashboard*`, `/admin*`, `/portal*`, `/api*`, `/documents*`, `/sacraments*`).

---

## Persyaratan Lingkungan Lokal

- `PHP >= 8.3` dengan ekstensi: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`
- `Composer >= 2.x`
- `Node.js >= 20/22` & `npm`

Verifikasi ekstensi PostgreSQL PHP:

```bash
php -m | grep -iE '^(pdo_pgsql|pgsql)$'
php -r 'echo "PDO drivers: " . implode(", ", PDO::getAvailableDrivers()) . PHP_EOL;'
```

---

## Instalasi & Menjalankan Lokal

```bash
# 1. Salin environment template (jangan pernah commit .env!)
cp .env.example .env

# 2. Pasang dependensi PHP & JS
composer install
npm install

# 3. Generate application key
php artisan key:generate

# 4. Jalankan migrasi & seeder RBAC (10 role inti + 2 permission set)
php artisan migrate
php artisan db:seed

# 5. Build aset frontend (Bootstrap 5 + Minimal Neo-Brutalism)
npm run build

# 6. Jalankan server lokal
php artisan serve
```

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```

---

## Koneksi Supabase PostgreSQL & Integrasi RLS

1. Gunakan role database khusus aplikasi **`paroki_app_user`** (`LOGIN`, `NOSUPERUSER`, `NOBYPASSRLS`) — **jangan** menggunakan `service_role` atau superuser untuk query web harian.
2. Isi variabel `DB_*` dan `SUPABASE_*` hanya melalui `.env` server atau secret manager hosting (jangan pernah di-commit ke Git).
3. Gunakan `DB_PORT=6543` (Supavisor Transaction Pooler) dan `DB_PGSQL_EMULATE_PREPARES=true`.
4. Rujukan fungsi helper PostgreSQL RLS tersedia di `database/sql/rls_helpers.sql` (belum dieksekusi ke database production).
5. Middleware `SetPostgresRlsContext` otomatis menyuntikkan konteks identitas pengguna Laravel via `set_config('app.current_user_id', ..., true)` di dalam `DB::transaction()` saat driver aktif adalah `pgsql`.

---

## Struktur Role & Permission Set

### 10 Role Inti
1. `super_admin` (Super Admin)
2. `pastor_paroki` (Pastor Paroki)
3. `sekretariat` (Sekretariat)
4. `bendahara_dkp` (Bendahara / DKP)
5. `koordinator_stasi` (Koordinator Stasi)
6. `ketua_wilayah` (Ketua Wilayah)
7. `ketua_lingkungan` (Ketua Lingkungan)
8. `pengurus_kategorial` (Pengurus Kategorial)
9. `umat` (Umat)
10. `pengunjung_publik` (Pengunjung Publik)

### 2 Permission Set Tambahan (Bukan Role Baru)
- `komsos_editor` — Draf konten, Warta, media, banner *(tanpa `content.approve` / `content.publish` untuk Separation of Duties `BR-017`)*.
- `liturgy_coordinator` — Jadwal Misa, rotasi imam, petugas liturgi, siklus rotasi sesuai cakupan lokasi.

---

## Alur GitHub

- `main`: rilis production yang telah diuji & disetujui.
- `develop`: integrasi pengembangan aktif.
- `feature/*`: cabang per fitur/modul.
