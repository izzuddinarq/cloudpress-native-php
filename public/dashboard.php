<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_login();

$user = current_user();
$totalPosts = db()->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$publishedPosts = db()->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalComments = db()->query('SELECT COUNT(*) FROM comments')->fetchColumn();
$totalViews = db()->query('SELECT COALESCE(SUM(views),0) FROM posts')->fetchColumn();
$stmt = db()->query("SELECT p.*, c.name AS category_name FROM posts p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC LIMIT 20");
$posts = $stmt->fetchAll();

$title = 'Dashboard';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="admin-shell">
    <div class="container">
        <div class="admin-top">
            <div>
                <span class="eyebrow">Dashboard</span>
                <h1>Halo, <?= e($user['name']) ?>.</h1>
            </div>
            <div class="actions">
                <a class="btn" href="<?= e(base_url('posts-create.php')) ?>">Tulis Artikel</a>
                <a class="btn btn-outline" href="<?= e(base_url('categories.php')) ?>">Kategori</a>
                <a class="btn btn-outline" href="<?= e(base_url('logout.php')) ?>">Keluar</a>
            </div>
        </div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <div class="admin-grid">
            <div class="admin-card"><strong><?= (int) $totalPosts ?></strong><span>Total Artikel</span></div>
            <div class="admin-card"><strong><?= (int) $publishedPosts ?></strong><span>Published</span></div>
            <div class="admin-card"><strong><?= (int) $totalComments ?></strong><span>Komentar</span></div>
            <div class="admin-card"><strong><?= (int) $totalViews ?></strong><span>Views</span></div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Published</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><strong><?= e($post['title']) ?></strong><br><span class="meta"><?= e($post['slug']) ?></span></td>
                        <td><?= e($post['category_name']) ?></td>
                        <td><span class="status <?= e($post['status']) ?>"><?= e($post['status']) ?></span></td>
                        <td><?= e(format_date($post['published_at'])) ?></td>
                        <td class="actions">
                            <a class="btn btn-small btn-outline" href="<?= e(base_url('post.php?slug=' . urlencode($post['slug']))) ?>">Lihat</a>
                            <a class="btn btn-small" href="<?= e(base_url('posts-edit.php?id=' . (int) $post['id'])) ?>">Edit</a>
                            <form method="post" action="<?= e(base_url('posts-delete.php')) ?>" onsubmit="return confirm('Hapus artikel ini?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
                                <button class="btn btn-small btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
