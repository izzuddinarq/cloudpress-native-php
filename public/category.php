<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    exit('Kategori tidak ditemukan.');
}

$stmt = db()->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
    FROM posts p
    JOIN categories c ON c.id = p.category_id
    JOIN users u ON u.id = p.user_id
    WHERE p.status = 'published' AND c.id = ?
    ORDER BY p.published_at DESC");
$stmt->execute([$category['id']]);
$posts = $stmt->fetchAll();
$title = 'Kategori ' . $category['name'];
require __DIR__ . '/../app/layout/header.php';
?>
<section class="section">
    <div class="container">
        <span class="eyebrow">Kategori</span>
        <h1><?= e($category['name']) ?></h1>
        <p><?= e($category['description']) ?></p>
        <div class="grid grid-3" style="margin-top:24px">
            <?php foreach ($posts as $post): ?>
                <article class="article-card">
                    <img src="<?= e(image_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>">
                    <div class="article-body">
                        <div class="meta"><span><?= e(format_date($post['published_at'])) ?></span></div>
                        <h3><a class="article-title" href="<?= e(base_url('post.php?slug=' . urlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['excerpt'] ?: str_limit($post['content'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$posts): ?><p>Belum ada artikel pada kategori ini.</p><?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
