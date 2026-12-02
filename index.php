<?php
require 'config.php';
$c = $GLOBALS['company'];
$layanan = get_layanan($pdo);
$artikel = get_artikel($pdo, 3);
$judul = 'Beranda';
require 'layout/public-header.php';
?>
<section class="hero">
    <div class="container">
        <p class="eyebrow">Solusi Bisnis &amp; Teknologi</p>
        <h1><?= e($c['tagline']) ?></h1>
        <p><?= e(potong($c['tentang'], 180)) ?></p>
        <div class="actions">
            <a href="kontak.php" class="btn btn-primary">Konsultasi Gratis <?= ikon('arrow') ?></a>
            <a href="layanan.php" class="btn btn-ghost">Lihat Layanan</a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="sec-head center">
            <p class="eyebrow">Layanan Kami</p>
            <h2>Apa yang Kami Kerjakan</h2>
            <p>Rangkaian layanan untuk mendukung pertumbuhan bisnis Anda, dari perencanaan hingga pemeliharaan.</p>
        </div>
        <div class="grid grid-4">
            <?php foreach ($layanan as $l): ?>
                <div class="svc">
                    <div class="ico"><?= ikon($l['ikon']) ?></div>
                    <h3><?= e($l['judul']) ?></h3>
                    <p><?= e(potong($l['deskripsi'], 110)) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-soft">
    <div class="container">
        <div class="split">
            <div>
                <div class="sec-head" style="margin-bottom:0">
                    <p class="eyebrow">Tentang Kami</p>
                    <h2><?= e($c['nama']) ?></h2>
                    <p><?= e($c['tentang']) ?></p>
                </div>
                <div class="stat-row">
                    <div><div class="n">10+</div><span>Tahun Pengalaman</span></div>
                    <div><div class="n">120+</div><span>Proyek Selesai</span></div>
                    <div><div class="n">50+</div><span>Klien Puas</span></div>
                </div>
            </div>
            <div>
                <div class="vm"><h4>Visi</h4><p><?= e($c['visi']) ?></p></div>
                <div class="vm"><h4>Misi</h4><p><?= e($c['misi']) ?></p></div>
                <a href="tentang.php" class="btn btn-outline" style="margin-top:22px">Selengkapnya <?= ikon('arrow') ?></a>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="sec-head center">
            <p class="eyebrow">Artikel</p>
            <h2>Wawasan Terbaru</h2>
        </div>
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
        </div>
    </div>
</section>

<section class="bg-soft" style="padding:56px 0">
    <div class="container center">
        <h2 style="font-size:26px; margin-bottom:12px">Siap memulai proyek Anda?</h2>
        <p class="muted" style="margin-bottom:24px">Diskusikan kebutuhan bisnis Anda bersama tim kami.</p>
        <a href="kontak.php" class="btn btn-dark">Hubungi Kami Sekarang <?= ikon('arrow') ?></a>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
