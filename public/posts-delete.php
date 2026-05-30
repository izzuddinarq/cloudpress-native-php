<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('DELETE FROM posts WHERE id = ?');
$stmt->execute([$id]);
flash('success', 'Artikel berhasil dihapus.');
redirect('dashboard.php');
