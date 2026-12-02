<?php
require '../config.php';
cek_login();

$nLayanan = (int)$pdo->query('SELECT COUNT(*) FROM layanan')->fetchColumn();
$nArtikel = (int)$pdo->query('SELECT COUNT(*) FROM artikel')->fetchColumn();
$nPesan = (int)$pdo->query('SELECT COUNT(*) FROM pesan')->fetchColumn();
$nBaru = (int)$pdo->query('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')->fetchColumn();
$pesanTerbaru = $pdo->query('SELECT * FROM pesan ORDER BY dibuat DESC LIMIT 5')->fetchAll();

$judul = 'Dashboard';
require 'layout/header.php';
?>
<div class="kpi">
    <div class="box"><div class="ico"><?= ikon('strategy') ?></div><div><div class="n"><?= $nLayanan ?></div><span>Layanan</span></div></div>
    <div class="box"><div class="ico"><?= ikon('doc') ?></div><div><div class="n"><?= $nArtikel ?></div><span>Artikel</span></div></div>
    <div class="box"><div class="ico"><?= ikon('inbox') ?></div><div><div class="n"><?= $nPesan ?></div><span>Total Pesan</span></div></div>
    <div class="box"><div class="ico"><?= ikon('mail') ?></div><div><div class="n"><?= $nBaru ?></div><span>Pesan Belum Dibaca</span></div></div>
</div>

<div class="card">
    <div class="card-head"><h3>Pesan Terbaru</h3><a href="pesan.php" class="btn btn-outline btn-sm">Lihat Semua</a></div>
    <table>
        <thead><tr><th>Nama</th><th>Subjek</th><th>Tanggal</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($pesanTerbaru as $p): ?>
            <tr>
                <td><b><?= e($p['nama']) ?></b><br><span class="small muted"><?= e($p['email']) ?></span></td>
                <td><?= e($p['subjek']) ?></td>
                <td class="small muted"><?= date('d/m/Y H:i', strtotime($p['dibuat'])) ?></td>
                <td><?= $p['dibaca'] ? '<span class="small muted">Dibaca</span>' : '<span class="tag-new">Baru</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pesanTerbaru): ?><tr><td colspan="4" class="center muted">Belum ada pesan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card" style="border-color:var(--warn-line); background:var(--warn-bg)">
    <div class="card-head"><h3 style="color:var(--warn-ink)">Versi Demo</h3></div>
    <p class="small" style="color:var(--warn-ink)">Anda memakai versi demo dengan batas <b><?= DEMO_MAX_LAYANAN ?> layanan</b> dan
        <b><?= DEMO_MAX_ARTIKEL ?> artikel</b>. Fitur edit konten, upload gambar, pengaturan perusahaan, manajemen user,
        dan lainnya dikunci. <a href="premium.php">Lihat perbandingan fitur</a> atau
        <a href="<?= link_wa() ?>" target="_blank">hubungi SUKIDEV</a>.</p>
</div>
<?php require 'layout/footer.php'; ?>
