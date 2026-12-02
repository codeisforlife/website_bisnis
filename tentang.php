<?php
require 'config.php';
$c = $GLOBALS['company'];
$judul = 'Tentang Kami';
require 'layout/public-header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>Tentang Kami</h1>
        <div class="crumb"><a href="index.php">Beranda</a> / Tentang</div>
    </div>
</section>

<section>
    <div class="container">
        <div class="split">
            <div>
                <div class="sec-head" style="margin-bottom:0">
                    <p class="eyebrow">Profil Perusahaan</p>
                    <h2><?= e($c['nama']) ?></h2>
                    <p><?= e($c['tentang']) ?></p>
                    <p style="margin-top:16px" class="muted">Kami percaya bahwa solusi terbaik lahir dari pemahaman
                        yang mendalam terhadap kebutuhan klien. Karena itu, setiap proyek kami mulai dengan mendengarkan.</p>
                </div>
            </div>
            <div>
                <div class="vm"><h4>Visi</h4><p><?= e($c['visi']) ?></p></div>
                <div class="vm"><h4>Misi</h4><p><?= e($c['misi']) ?></p></div>
            </div>
        </div>
    </div>
</section>

<section class="bg-soft">
    <div class="container">
        <div class="sec-head center">
            <p class="eyebrow">Nilai Kami</p>
            <h2>Prinsip yang Kami Pegang</h2>
        </div>
        <div class="grid grid-3">
            <div class="svc"><div class="ico"><?= ikon('shield') ?></div><h3>Integritas</h3><p>Transparan dan jujur dalam setiap tahap kerja sama.</p></div>
            <div class="svc"><div class="ico"><?= ikon('growth') ?></div><h3>Berorientasi Hasil</h3><p>Fokus pada dampak nyata bagi bisnis klien, bukan sekadar luaran.</p></div>
            <div class="svc"><div class="ico"><?= ikon('support') ?></div><h3>Kolaboratif</h3><p>Bekerja sebagai mitra, mendampingi dari awal hingga setelah proyek selesai.</p></div>
        </div>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
