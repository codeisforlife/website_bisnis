<?php
require 'config.php';
$artikel = get_artikel($pdo);
$judul = 'Artikel';
require 'layout/public-header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>Artikel</h1>
        <div class="crumb"><a href="index.php">Beranda</a> / Artikel</div>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-3">
            <?php foreach ($artikel as $a): ?>
                <article class="art">
                    <div class="thumb"></div>
                    <div class="body">
                        <div class="date"><?= tanggal_id($a['tanggal']) ?></div>
                        <h3><?= e($a['judul']) ?></h3>
                        <p><?= e($a['ringkasan']) ?></p>
                        <a class="more" href="artikel-detail.php?id=<?= $a['id'] ?>">Baca selengkapnya <?= ikon('arrow') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$artikel): ?><p class="muted">Belum ada artikel.</p><?php endif; ?>
        </div>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
