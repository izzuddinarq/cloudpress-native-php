<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../auth.php';
$categories = get_categories();
$user = current_user();
$title = $title ?? app_name();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website blog profesional berbasis PHP native dan MySQL untuk final project cloud computing.">
    <title><?= e($title) ?> | <?= e(app_name()) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(base_url('index.php')) ?>">
            <span class="brand-mark">CP</span>
            <span><?= e(app_name()) ?></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Buka menu">☰</button>
        <nav class="main-nav">
            <a href="<?= e(base_url('index.php')) ?>" class="<?= current_path() === 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= e(base_url('about.php')) ?>" class="<?= current_path() === 'about.php' ? 'active' : '' ?>">Tentang</a>
            <div class="nav-dropdown">
                <button type="button">Kategori</button>
                <div class="dropdown-panel">
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= e(base_url('category.php?slug=' . urlencode($cat['slug']))) ?>"><?= e($cat['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?= e(base_url('search.php')) ?>">Cari</a>
            <?php if ($user): ?>
                <a class="btn btn-small" href="<?= e(base_url('dashboard.php')) ?>">Dashboard</a>
            <?php else: ?>
                <a class="btn btn-small" href="<?= e(base_url('login.php')) ?>">Admin</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
