<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/csrf.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
    FROM posts p
    JOIN categories c ON c.id = p.category_id
    JOIN users u ON u.id = p.user_id
    WHERE p.slug = ? AND p.status = 'published'
    LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    exit('Artikel tidak ditemukan.');
}

db()->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$post['id']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($name === '' || $email === '' || $content === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Nama, email, dan komentar wajib diisi dengan benar.');
    } else {
        $stmt = db()->prepare("INSERT INTO comments (post_id, name, email, content, status) VALUES (?, ?, ?, ?, 'approved')");
        $stmt->execute([$post['id'], $name, $email, $content]);
        flash('success', 'Komentar berhasil dikirim.');
    }
    redirect('post.php?slug=' . urlencode($slug));
}

$comments = db()->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments->execute([$post['id']]);
$comments = $comments->fetchAll();

$recent = db()->prepare("SELECT title, slug FROM posts WHERE status = 'published' AND id <> ? ORDER BY published_at DESC LIMIT 5");
$recent->execute([$post['id']]);
$recentPosts = $recent->fetchAll();

$title = $post['title'];
require __DIR__ . '/../app/layout/header.php';
?>
<section class="article-page">
    <div class="container article-layout">
        <article>
            <div class="meta">
                <a class="badge" href="<?= e(base_url('category.php?slug=' . urlencode($post['category_slug']))) ?>"><?= e($post['category_name']) ?></a>
                <span><?= e(format_date($post['published_at'])) ?></span>
                <span>Oleh <?= e($post['author_name']) ?></span>
                <span><?= (int) $post['views'] + 1 ?> views</span>
            </div>
            <h1><?= e($post['title']) ?></h1>
            <p><?= e($post['excerpt']) ?></p>
            <img class="article-cover" src="<?= e(image_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>">
            <div class="prose">
                <?= nl2br(e($post['content'])) ?>
            </div>

            <section class="section">
                <h2>Komentar</h2>
                <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
                <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
                <div class="card">
                    <?php if (!$comments): ?>
                        <p>Belum ada komentar. Jadilah yang pertama.</p>
                    <?php endif; ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment">
                            <strong><?= e($comment['name']) ?></strong>
                            <span class="meta"><?= e(format_date($comment['created_at'])) ?></span>
                            <p><?= nl2br(e($comment['content'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="form-card" style="margin-top:20px">
                    <h3>Tulis komentar</h3>
                    <form method="post" class="form-grid">
                        <?= csrf_field() ?>
                        <div class="form-row"><label>Nama</label><input type="text" name="name" required></div>
                        <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
                        <div class="form-row"><label>Komentar</label><textarea name="content" required></textarea></div>
                        <button class="btn" type="submit">Kirim Komentar</button>
                    </form>
                </div>
            </section>
        </article>
        <aside class="sidebar">
            <div class="card">
                <h3>Artikel Terbaru</h3>
                <?php foreach ($recentPosts as $item): ?>
                    <p><a href="<?= e(base_url('post.php?slug=' . urlencode($item['slug']))) ?>"><?= e($item['title']) ?></a></p>
                <?php endforeach; ?>
            </div>
            <div class="card">
                <h3>Cloud Ready</h3>
                <p>Endpoint health check tersedia di <code>/health.php</code> untuk ALB.</p>
            </div>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
