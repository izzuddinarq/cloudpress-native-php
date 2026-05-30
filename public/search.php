<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';

$q = trim($_GET['q'] ?? '');
$posts = [];
if ($q !== '') {
    $stmt = db()->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM posts p
        JOIN categories c ON c.id = p.category_id
        WHERE p.status = 'published' AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)
        ORDER BY p.published_at DESC");
    $term = '%' . $q . '%';
    $stmt->execute([$term, $term, $term]);
    $posts = $stmt->fetchAll();
}
$title = 'Cari Artikel';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="section">
    <div class="container">
        <span class="eyebrow">Pencarian</span>
        <h1>Cari artikel cloud.</h1>
        <form method="get" class="form-card form-grid" style="margin: 24px 0">
            <div class="form-row"><label>Kata kunci</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Contoh: RDS, S3, Terraform"></div>
            <button class="btn" type="submit">Cari</button>
        </form>
        <?php if ($q !== ''): ?>
            <h2>Hasil untuk: <?= e($q) ?></h2>
            <div class="grid grid-3" style="margin-top:20px">
                <?php foreach ($posts as $post): ?>
                    <article class="article-card">
                        <img src="<?= e(image_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>">
                        <div class="article-body">
                            <span class="badge"><?= e($post['category_name']) ?></span>
                            <h3><a class="article-title" href="<?= e(base_url('post.php?slug=' . urlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h3>
                            <p><?= e($post['excerpt'] ?: str_limit($post['content'])) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$posts): ?><p>Tidak ada artikel yang cocok.</p><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
