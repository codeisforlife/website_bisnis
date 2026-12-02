<?php $hal = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Dashboard') ?> — Admin <?= APP_NAME ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-body">
<div class="admin-wrap">
    <aside class="admin-side">
        <div class="brand">
            <span class="mark">N</span>
            <span><b>Admin Panel</b><small><?= APP_VERSION ?></small></span>
        </div>
        <nav class="admin-nav">
            <div class="grp">Utama</div>
            <a href="index.php" class="<?= $hal == 'index.php' ? 'active' : '' ?>"><?= ikon('grid') ?><span class="lbl">Dashboard</span></a>
            <a href="layanan.php" class="<?= $hal == 'layanan.php' ? 'active' : '' ?>"><?= ikon('strategy') ?><span class="lbl">Layanan</span></a>
            <a href="artikel.php" class="<?= $hal == 'artikel.php' ? 'active' : '' ?>"><?= ikon('doc') ?><span class="lbl">Artikel</span></a>
            <a href="pesan.php" class="<?= $hal == 'pesan.php' ? 'active' : '' ?>"><?= ikon('inbox') ?><span class="lbl">Pesan Masuk</span></a>
            <a href="pengaturan.php" class="<?= $hal == 'pengaturan.php' ? 'active' : '' ?>"><?= ikon('settings') ?><span class="lbl">Pengaturan</span></a>

            <div class="grp">Fitur Premium</div>
            <a href="premium.php?fitur=Upload+Gambar+%26+Galeri" class="locked"><?= ikon('image') ?><span class="lbl">Galeri &amp; Media</span> <?= ikon('lock') ?></a>
            <a href="premium.php?fitur=Manajemen+User" class="locked"><?= ikon('users') ?><span class="lbl">Manajemen User</span> <?= ikon('lock') ?></a>
            <a href="premium.php" class="<?= $hal == 'premium.php' ? 'active' : '' ?>"><?= ikon('growth') ?><span class="lbl">Upgrade ke Full</span></a>

            <div class="grp">Lainnya</div>
            <a href="../index.php" target="_blank"><?= ikon('arrow') ?><span class="lbl">Lihat Website</span></a>
            <a href="logout.php"><?= ikon('logout') ?><span class="lbl">Logout</span></a>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-top">
            <div class="pg"><?= e($judul ?? 'Dashboard') ?></div>
            <div class="who">Masuk sebagai <b><?= e($_SESSION['user']['nama']) ?></b></div>
        </div>
        <div class="admin-demo">
            Mode <b>DEMO</b> — sebagian fitur dikunci.
            <a href="<?= link_wa() ?>" target="_blank">Unlock versi full ke SUKIDEV (WA <?= SUKIDEV_WA_TAMPIL ?>)</a>
        </div>
        <div class="admin-content">
            <?= flash() ?>
