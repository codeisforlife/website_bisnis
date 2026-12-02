<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM artikel WHERE id = ?');
$stmt->execute([$id]);
$a = $stmt->fetch();
if (!$a) {
    http_response_code(404);
    $judul = 'Artikel tidak ditemukan';
    require 'layout/public-header.php';
    echo '<section class="container" style="padding:80px 24px"><h2>Artikel tidak ditemukan.</h2><p class="muted"><a href="artikel.php">Kembali ke daftar artikel</a></p></section>';
    require 'layout/public-footer.php';
    exit;
}
$judul = $a['judul'];
require 'layout/public-header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1 style="font-size:30px; max-width:800px"><?= e($a['judul']) ?></h1>
        <div class="crumb"><a href="index.php">Beranda</a> / <a href="artikel.php">Artikel</a> / <?= tanggal_id($a['tanggal']) ?></div>
    </div>
</section>

<section>
    <div class="container">
        <div class="prose">
            <p class="muted" style="font-style:italic; border-left:3px solid var(--line); padding-left:16px"><?= e($a['ringkasan']) ?></p>
            <?php foreach (preg_split('/\n+/', $a['isi']) as $par): if (trim($par)): ?>
                <p><?= e($par) ?></p>
            <?php endif; endforeach; ?>
            <p style="margin-top:30px"><a href="artikel.php" class="btn btn-outline">Kembali ke Artikel</a></p>
        </div>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
