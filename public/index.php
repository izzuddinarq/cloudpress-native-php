<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';

$title = 'Beranda';
$stmt = db()->query("SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
    FROM posts p
    JOIN categories c ON c.id = p.category_id
    JOIN users u ON u.id = p.user_id
    WHERE p.status = 'published'
    ORDER BY p.published_at DESC
    LIMIT 6");
$posts = $stmt->fetchAll();

$featured = $posts[0] ?? null;
$totalPosts = db()->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalCategories = db()->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalViews = db()->query("SELECT COALESCE(SUM(views),0) FROM posts")->fetchColumn();

require __DIR__ . '/../app/layout/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">PHP Native + MySQL + AWS Ready</span>
            <h1>Portal blog cloud yang cepat, rapi, dan siap demo.</h1>
            <p>CloudPress membantu tim menampilkan artikel, studi kasus, dan dokumentasi cloud dalam satu website profesional. Sistem ini memakai PHP native, database MySQL, dashboard admin, dan struktur yang siap dipindahkan ke AWS.</p>
            <div class="hero-actions">
                <a class="btn" href="#artikel">Lihat Artikel</a>
                <a class="btn btn-outline" href="<?= e(base_url('about.php')) ?>">Tentang Proyek</a>
            </div>
        </div>
        <div class="stats-card">
            <span class="eyebrow">Status Sistem</span>
            <h2>Konten terukur. Data tersimpan.</h2>
            <p>Semua artikel, kategori, user, komentar, dan statistik tersimpan di database.</p>
            <div class="stat-row">
                <div class="stat"><strong><?= (int) $totalPosts ?></strong><span>Artikel</span></div>
                <div class="stat"><strong><?= (int) $totalCategories ?></strong><span>Kategori</span></div>
                <div class="stat"><strong><?= (int) $totalViews ?></strong><span>Views</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="artikel">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Artikel Terbaru</span>
                <h2>Insight cloud computing terbaru.</h2>
            </div>
            <a class="btn btn-outline" href="<?= e(base_url('search.php')) ?>">Cari Artikel</a>
        </div>
        <div class="grid grid-3">
            <?php foreach ($posts as $post): ?>
                <article class="article-card">
                    <a href="<?= e(base_url('post.php?slug=' . urlencode($post['slug']))) ?>">
                        <img src="<?= e(image_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>">
                    </a>
                    <div class="article-body">
                        <div class="meta">
                            <a class="badge" href="<?= e(base_url('category.php?slug=' . urlencode($post['category_slug']))) ?>"><?= e($post['category_name']) ?></a>
                            <span><?= e(format_date($post['published_at'])) ?></span>
                        </div>
                        <h3><a class="article-title" href="<?= e(base_url('post.php?slug=' . urlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['excerpt'] ?: str_limit($post['content'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid grid-3">
        <div class="card">
            <span class="badge">Compute</span>
            <h3>Siap deploy ke EC2</h3>
            <p>Aplikasi berjalan di PHP dengan Apache atau Nginx. Endpoint health check tersedia untuk ALB.</p>
        </div>
        <div class="card">
            <span class="badge">Database</span>
            <h3>MySQL siap RDS</h3>
            <p>Query memakai PDO prepared statement agar lebih aman dan mudah dipindah ke Amazon RDS.</p>
        </div>
        <div class="card">
            <span class="badge">Storage</span>
            <h3>Upload siap S3</h3>
            <p>Saat lokal file masuk ke folder uploads. Saat cloud, alur ini dapat diganti ke S3 dan CloudFront.</p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
