# 2. Laporan Pengujian Integrasi (`integration-test-report`)
- **Ruang Lingkup:** Integrasi website publik Tahap 3 dengan modul operasional Tahap 5 serta master data Tahap 2.
- **Pengujian (`Stage6IntegrationAndSecurityTest.php`):**
  - Draf berita tidak tampil di `/berita` dan `/berita/{slug}` → `404`; setelah disetujui Pastor Paroki → tampil publik.
  - Draf jadwal Misa tidak tampil di `/jadwal-misa`; setelah disahkan Pastor → tampil publik.
  - Draf Warta PDF tidak tampil di `/warta-paroki`; setelah diterbitkan → tampil publik.
  - Pastor dapat mengakses `GET /dashboard/operasional/berita` dan `POST /dashboard/operasional/jadwal-misa/{id}/terbitkan`.
- **Status Akhir:** **LULUS (43/43 tests, 333 assertions)**.
