# Modul Sakramen (`sacrament-management`)
- 7 jenis layanan (`sacrament_types`), alur 9 status (`draft` s.d. `cancelled`) dengan histori *append-only* (`sacrament_application_status_history`).
- Dokumen privat disimpan melalui `DocumentStorageService` (`storage/app/private` lokal / private bucket Supabase), wajib otorisasi sebelum unduh, dan tercatat di `audit_logs`.
- Umat hanya dapat mengakses pengajuan miliknya sendiri (`authz.sacrament.denied` dicatat bila melanggar).
