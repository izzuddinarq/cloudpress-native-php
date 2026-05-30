<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    http_response_code(404);
    exit('Artikel tidak ditemukan.');
}

$categories = get_categories();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $titleInput = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: slugify($titleInput);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $status = in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft';
        $publishedAt = $post['published_at'];
        if ($status === 'published' && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s');
        }
        $cover = upload_cover($_FILES['cover_image'] ?? []) ?: $post['cover_image'];

        if ($titleInput === '' || $content === '' || $categoryId <= 0) {
            throw new RuntimeException('Judul, kategori, dan konten wajib diisi.');
        }

        $stmt = db()->prepare('UPDATE posts SET category_id = ?, title = ?, slug = ?, excerpt = ?, content = ?, cover_image = ?, status = ?, published_at = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$categoryId, $titleInput, $slug, $excerpt, $content, $cover, $status, $publishedAt, $id]);
        flash('success', 'Artikel berhasil diperbarui.');
        redirect('dashboard.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$title = 'Edit Artikel';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="admin-shell">
    <div class="container">
        <div class="admin-top"><div><span class="eyebrow">Admin</span><h1>Edit Artikel</h1></div><a class="btn btn-outline" href="<?= e(base_url('dashboard.php')) ?>">Kembali</a></div>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="form-card form-grid">
            <?= csrf_field() ?>
            <div class="grid grid-2">
                <div class="form-row"><label>Judul</label><input type="text" name="title" value="<?= e($post['title']) ?>" data-slug-source required></div>
                <div class="form-row"><label>Slug</label><input type="text" name="slug" value="<?= e($post['slug']) ?>" data-slug-target></div>
            </div>
            <div class="grid grid-2">
                <div class="form-row"><label>Kategori</label><select name="category_id" required><?php foreach ($categories as $cat): ?><option value="<?= (int) $cat['id'] ?>" <?= (int) $cat['id'] === (int) $post['category_id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></div>
                <div class="form-row"><label>Status</label><select name="status"><option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option><option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option></select></div>
            </div>
            <div class="form-row"><label>Ringkasan</label><textarea name="excerpt" maxlength="350"><?= e($post['excerpt']) ?></textarea></div>
            <div class="form-row"><label>Konten</label><textarea name="content" required><?= e($post['content']) ?></textarea></div>
            <div class="form-row"><label>Cover Baru</label><input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"></div>
            <button class="btn" type="submit">Simpan Perubahan</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
