<?php
require_once __DIR__ . '/../app/helpers.php';
$title = 'Tentang Proyek';
require __DIR__ . '/../app/layout/header.php';
?>
<section class="section">
    <div class="container article-layout">
        <div>
            <span class="eyebrow">Tentang Proyek</span>
            <h1>Website blog profesional untuk Final Project Cloud Computing.</h1>
            <p>CloudPress adalah aplikasi blog berbasis PHP native dan MySQL. Website ini dibuat untuk menunjukkan integrasi aplikasi, database, storage, load balancer, CDN, monitoring, dan keamanan pada lingkungan cloud.</p>
            <div class="grid grid-2" style="margin-top:24px">
                <div class="card"><h3>Fitur publik</h3><p>Beranda, daftar artikel, detail artikel, kategori, pencarian, dan komentar.</p></div>
                <div class="card"><h3>Fitur admin</h3><p>Login admin, dashboard, CRUD artikel, CRUD kategori, dan upload cover.</p></div>
                <div class="card"><h3>Database</h3><p>MySQL menyimpan user, kategori, artikel, komentar, dan statistik view.</p></div>
                <div class="card"><h3>AWS ready</h3><p>Aplikasi siap dipasang ke EC2 dan memakai RDS, S3, CloudFront, ALB, Auto Scaling, dan CloudWatch.</p></div>
            </div>
        </div>
        <aside class="sidebar">
            <div class="card">
                <h3>Stack</h3>
                <p>PHP Native</p>
                <p>MySQL</p>
                <p>PDO Prepared Statement</p>
                <p>HTML, CSS, JavaScript</p>
            </div>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/../app/layout/footer.php'; ?>
