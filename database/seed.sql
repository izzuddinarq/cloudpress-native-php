USE cloudpress;

INSERT INTO users (name, email, password_hash, role) VALUES
('Administrator', 'admin@cloudpress.test', '$2y$12$fhA75BOsxVHDponehFjb4erfjfYr0Ut1GwKOuTfaR37MHg/DPMT/K', 'admin');

INSERT INTO categories (name, slug, description) VALUES
('Cloud Architecture', 'cloud-architecture', 'Artikel tentang desain arsitektur cloud yang aman dan skalabel.'),
('DevOps', 'devops', 'Praktik deployment, automation, dan Infrastructure as Code.'),
('Security', 'security', 'Keamanan aplikasi, jaringan, IAM, dan data.'),
('Cost Optimization', 'cost-optimization', 'Strategi mengelola biaya cloud dengan efisien.');

INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, status, views, published_at) VALUES
(1, 1, 'Membangun Blog Cloud yang Siap Skalabilitas', 'membangun-blog-cloud-yang-siap-skalabilitas', 'Panduan singkat merancang blog modern dengan compute, database, storage, CDN, dan monitoring.', 'Website blog yang baik tidak hanya tampil menarik. Website juga perlu arsitektur yang jelas. Pada proyek ini, aplikasi PHP berjalan pada compute layer. Database MySQL menyimpan artikel, kategori, user, komentar, dan statistik. Storage menyimpan file upload. CDN melayani konten statis agar akses lebih cepat. Monitoring membantu tim melihat status sistem sebelum masalah terasa oleh pengguna.\n\nDesain ini cocok untuk final project karena memenuhi komponen compute, database, storage, networking, dan monitoring. Struktur aplikasi tetap sederhana agar mudah dijelaskan saat demo.', 'published', 12, NOW()),
(1, 2, 'Kenapa Terraform Penting untuk Final Project Cloud', 'kenapa-terraform-penting-untuk-final-project-cloud', 'Terraform membuat infrastruktur dapat dibuat ulang, diaudit, dan disimpan di Git.', 'Infrastructure as Code membantu tim membangun resource cloud secara konsisten. VPC, subnet, security group, EC2, RDS, dan S3 dapat ditulis sebagai kode. Tim dapat menjalankan terraform plan untuk melihat perubahan sebelum deploy. Dengan cara ini, perubahan infrastruktur lebih aman dan mudah ditelusuri melalui commit history.\n\nUntuk proyek kecil, struktur modul networking, compute, database, dan iam sudah cukup. Struktur ini juga memudahkan pembagian tugas antar anggota kelompok.', 'published', 8, NOW()),
(1, 3, 'Checklist Keamanan Dasar untuk Aplikasi PHP di AWS', 'checklist-keamanan-dasar-untuk-aplikasi-php-di-aws', 'Keamanan dimulai dari prepared statement, password hashing, IAM role, dan pembatasan akses jaringan.', 'Aplikasi ini memakai PDO prepared statement untuk mencegah SQL injection. Password admin disimpan dengan password_hash. Form penting memakai CSRF token. Saat deploy ke AWS, database harus berada di private subnet. Security group database hanya menerima koneksi dari aplikasi. Secret tidak boleh ditulis di Git. Gunakan Secrets Manager atau environment variable yang aman.\n\nLangkah sederhana ini membantu aplikasi tetap aman tanpa membuat arsitektur terlalu rumit.', 'published', 15, NOW()),
(1, 4, 'Cara Menekan Biaya Cloud Saat Demo', 'cara-menekan-biaya-cloud-saat-demo', 'Gunakan free tier, matikan resource idle, dan pasang budget alert sejak awal.', 'Biaya cloud perlu dipantau sejak awal proyek. Gunakan instance kecil untuk demo. Pasang budget alert agar tim mendapat notifikasi saat biaya mendekati batas. Matikan resource yang tidak dipakai. Gunakan lifecycle policy untuk file lama di storage. Setelah demo selesai, jangan langsung hapus resource sebelum nilai final keluar. Namun, resource mahal bisa dihentikan jika dosen sudah tidak perlu verifikasi langsung.\n\nKebiasaan ini menunjukkan cost awareness yang penting untuk cloud engineering.', 'published', 6, NOW());

INSERT INTO comments (post_id, name, email, content, status) VALUES
(1, 'Dosen Penguji', 'dosen@example.com', 'Struktur aplikasi sudah jelas dan mudah diuji.', 'approved'),
(3, 'Reviewer', 'reviewer@example.com', 'Bagian keamanan cocok untuk dijelaskan saat Q&A.', 'approved');
