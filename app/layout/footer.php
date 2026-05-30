</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="<?= e(base_url('index.php')) ?>">
                <span class="brand-mark">CP</span>
                <span><?= e(app_name()) ?></span>
            </a>
            <p>Portal artikel cloud computing yang dibangun dengan PHP native, MySQL, dan desain siap deploy ke AWS.</p>
        </div>
        <div>
            <h4>Navigasi</h4>
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <a href="<?= e(base_url('about.php')) ?>">Tentang</a>
            <a href="<?= e(base_url('search.php')) ?>">Cari Artikel</a>
        </div>
        <div>
            <h4>Cloud Ready</h4>
            <p>Siap untuk EC2, RDS, S3, CloudFront, ALB, Auto Scaling, CloudWatch, dan Secrets Manager.</p>
        </div>
    </div>
    <div class="container copyright">&copy; <?= date('Y') ?> <?= e(app_name()) ?>. Dibuat untuk Final Project Cloud Computing.</div>
</footer>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
</body>
</html>
