<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_login();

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
        $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
        $cover = upload_cover($_FILES['cover_image'] ?? []);

        if ($titleInput === '' || $content === '' || $categoryId <= 0) {
            throw new RuntimeException('Judul, kategori, dan konten wajib diisi.');
        }

        $stmt = db()->prepare('INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, cover_image, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([current_user()['id'], $categoryId, $titleInput, $slug, $excerpt, $content, $cover, $status, $publishedAt]);
        flash('success', 'Artikel berhasil dibuat.');
        redirect('dashboard.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$title = 'Tulis Artikel';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="admin-shell">
    <div class="container">
        <div class="admin-top">
            <div><span class="eyebrow">Admin</span><h1>Tulis Artikel Baru</h1></div>
            <a class="btn btn-outline" href="<?= e(base_url('dashboard.php')) ?>">Kembali</a>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="form-card form-grid">
            <?= csrf_field() ?>
            <div class="grid grid-2">
                <div class="form-row"><label>Judul</label><input type="text" name="title" data-slug-source required></div>
                <div class="form-row"><label>Slug</label><input type="text" name="slug" data-slug-target></div>
            </div>
            <div class="grid grid-2">
                <div class="form-row"><label>Kategori</label><select name="category_id" required><option value="">Pilih</option><?php foreach ($categories as $cat): ?><option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option><?php endforeach; ?></select></div>
                <div class="form-row"><label>Status</label><select name="status"><option value="draft">Draft</option><option value="published">Published</option></select></div>
            </div>
            <div class="form-row"><label>Ringkasan</label><textarea name="excerpt" maxlength="350"></textarea></div>
            <div class="form-row"><label>Konten</label><textarea name="content" required></textarea></div>
            <div class="form-row"><label>Cover</label><input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"></div>
            <button class="btn" type="submit">Simpan Artikel</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
