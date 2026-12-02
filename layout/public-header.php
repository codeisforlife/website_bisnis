<?php $hal = basename($_SERVER['PHP_SELF']); $c = $GLOBALS['company']; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? $c['nama']) ?> — <?= e($c['nama']) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="demo-strip">
    Website ini adalah <b>VERSI DEMO</b> dengan fitur terbatas.
    <a href="<?= link_wa() ?>" target="_blank">Pesan versi lengkap ke SUKIDEV</a>
</div>
<header class="site-head">
    <div class="container">
        <a class="logo" href="index.php">
            <span class="mark">N</span>
            <span><b><?= e($c['nama']) ?></b><span><?= e($c['tagline']) ?></span></span>
        </a>
        <nav class="nav">
            <a href="index.php" class="<?= $hal == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="tentang.php" class="<?= $hal == 'tentang.php' ? 'active' : '' ?>">Tentang</a>
            <a href="layanan.php" class="<?= $hal == 'layanan.php' ? 'active' : '' ?>">Layanan</a>
            <a href="artikel.php" class="<?= in_array($hal, ['artikel.php', 'artikel-detail.php']) ? 'active' : '' ?>">Artikel</a>
            <a href="kontak.php" class="btn btn-primary btn-sm">Hubungi Kami</a>
        </nav>
    </div>
</header>
