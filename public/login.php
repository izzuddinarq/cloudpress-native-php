<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attempt_login($email, $password)) {
        redirect('dashboard.php');
    }
    $error = 'Email atau password salah.';
}

$title = 'Login Admin';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="login-wrap">
    <div class="form-card login-card">
        <span class="eyebrow">Admin Area</span>
        <h1>Masuk Dashboard</h1>
        <p>Gunakan akun seed awal: admin@cloudpress.test dengan password Admin123!</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-row"><label>Email</label><input type="email" name="email" value="admin@cloudpress.test" required></div>
            <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
            <button class="btn" type="submit">Masuk</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
