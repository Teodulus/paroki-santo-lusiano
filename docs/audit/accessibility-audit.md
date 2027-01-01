# 8. Audit Aksesibilitas (`accessibility-audit`)
- **Acuan:** WCAG 2.2 Level AA (evaluasi kode Blade & CSS; *automated Lighthouse CLI tidak terpasang di VM*).
- **Kelebihan Terkonfirmasi:**
  - `lang="id"`, skip-link (`Loncat ke konten utama`), semantic `<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`.
  - Ukuran font dasar `16px` (`Inter`) dengan heading `Cormorant Garamond`, tombol sentuh minimal `44px`, `:focus-visible` outline jelas.
  - Kontras warna aman pada latar emas `#E8BE54` (selalu memakai teks gelap `#1A1718`).
  - Label form permanen dan status disertai teks/ikon (tidak hanya warna).
- **Tindak Lanjut Direkomendasikan:** Jalankan audit Lighthouse/WAVE pada browser lokal setelah staging aktif.
- **Status Akhir:** `SELESAI (EVALUASI KODE LOKAL)`.
