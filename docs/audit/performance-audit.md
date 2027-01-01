# 9. Audit Performa (`performance-audit`)
- **Build Produksi Vite (`npm run build`):**
  - `public/build/assets/app-BwJGNE8M.css`: `319.49 kB` (`46.29 kB` gzip)
  - `public/build/assets/app-BcNCnODD.js`: `81.93 kB` (`24.75 kB` gzip)
  - Waktu build: **`1.27s`**
- **Optimasi Backend:** Eager loading (`with`, `withCount`) dipakai pada direktori wilayah & dashboard; pagination diterapkan pada seluruh daftar panjang (`lingkungan`, `wilayah`, `people`, `families`, `appointments`, `audit_logs`, `news`, `warta`).
- **Catatan Pengukuran CWV:** LCP/INP/CLS belum diukur via Lighthouse CLI (tidak tersedia di VM) → **`MENUNGGU PENGUKURAN STAGING`**.
