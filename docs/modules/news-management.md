# Modul Berita & CMS (`news-management`)
- Alur `draft → review → approved/published` dengan **Separation of Duties (`BR-017`)**: permission set `komsos_editor` hanya memiliki `news.create` dan `news.review`, **tanpa** `news.publish`.
- Publikasi wajib menyimpan `approved_by` dan catatan `news_approvals`.
