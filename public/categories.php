<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'create';
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        flash('success', 'Kategori berhasil dihapus.');
        redirect('categories.php');
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name !== '') {
        db()->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)')->execute([$name, slugify($name), $description]);
        flash('success', 'Kategori berhasil dibuat.');
    }
    redirect('categories.php');
}

$categories = db()->query('SELECT c.*, COUNT(p.id) AS total_posts FROM categories c LEFT JOIN posts p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name ASC')->fetchAll();
$title = 'Kategori';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="admin-shell">
    <div class="container">
        <div class="admin-top"><div><span class="eyebrow">Admin</span><h1>Kelola Kategori</h1></div><a class="btn btn-outline" href="<?= e(base_url('dashboard.php')) ?>">Kembali</a></div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <form method="post" class="form-card form-grid" style="margin-bottom:24px">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">
            <div class="grid grid-2">
                <div class="form-row"><label>Nama Kategori</label><input type="text" name="name" required></div>
                <div class="form-row"><label>Deskripsi</label><input type="text" name="description"></div>
            </div>
            <button class="btn" type="submit">Tambah Kategori</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Slug</th><th>Total Artikel</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= e($category['name']) ?></td>
                        <td><?= e($category['slug']) ?></td>
                        <td><?= (int) $category['total_posts'] ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Hapus kategori ini? Artikel terkait juga dapat terpengaruh.')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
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
