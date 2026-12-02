<?php $c = $GLOBALS['company']; ?>
<footer class="site-foot">
    <div class="container">
        <div class="foot-grid">
            <div>
                <a class="logo" href="index.php" style="margin-bottom:16px">
                    <span class="mark">N</span>
                    <span><b><?= e($c['nama']) ?></b></span>
                </a>
                <p style="max-width:340px"><?= e(potong($c['tentang'], 150)) ?></p>
            </div>
            <div>
                <h5>Navigasi</h5>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="tentang.php">Tentang Kami</a></li>
                    <li><a href="layanan.php">Layanan</a></li>
                    <li><a href="artikel.php">Artikel</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h5>Kontak</h5>
                <ul>
                    <li><?= e($c['alamat']) ?></li>
                    <li><?= e($c['telepon']) ?></li>
                    <li><?= e($c['email']) ?></li>
                </ul>
                <a href="<?= base_admin() ?>login.php" style="font-size:13px">Login Admin</a>
            </div>
        </div>
        <div class="foot-bottom">
            <span>&copy; <?= date('Y') ?> <?= e($c['nama']) ?>. Semua hak dilindungi.</span>
            <span>Versi demo dibuat oleh <a href="<?= link_wa() ?>" target="_blank" style="color:#cdd7e3">SUKIDEV</a> · WA <?= SUKIDEV_WA_TAMPIL ?></span>
        </div>
    </div>
</footer>
</body>
</html>
