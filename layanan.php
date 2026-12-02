<?php
require 'config.php';
$layanan = get_layanan($pdo);
$judul = 'Layanan';
require 'layout/public-header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>Layanan</h1>
        <div class="crumb"><a href="index.php">Beranda</a> / Layanan</div>
    </div>
</section>

<section>
    <div class="container">
        <div class="sec-head center">
            <p class="eyebrow">Apa yang Kami Tawarkan</p>
            <h2>Layanan Profesional</h2>
            <p>Solusi menyeluruh yang dirancang untuk mendukung setiap tahap pertumbuhan bisnis Anda.</p>
        </div>
        <div class="grid grid-2">
            <?php foreach ($layanan as $l): ?>
                <div class="svc" style="display:flex; gap:20px; padding:26px">
                    <div class="ico" style="flex-shrink:0; margin-bottom:0"><?= ikon($l['ikon']) ?></div>
                    <div>
                        <h3><?= e($l['judul']) ?></h3>
                        <p><?= e($l['deskripsi']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-soft" style="padding:56px 0">
    <div class="container center">
        <h2 style="font-size:24px; margin-bottom:12px">Butuh layanan yang disesuaikan?</h2>
        <p class="muted" style="margin-bottom:22px">Ceritakan kebutuhan Anda dan kami siapkan penawaran yang sesuai.</p>
        <a href="kontak.php" class="btn btn-primary">Minta Penawaran <?= ikon('arrow') ?></a>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
