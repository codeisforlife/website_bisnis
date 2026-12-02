<?php
require '../config.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if (($_POST['aksi'] ?? '') === 'hapus') {
        $pdo->prepare('DELETE FROM pesan WHERE id = ?')->execute([(int)$_POST['id']]);
        redirect('pesan.php', 'Pesan dihapus.');
    }
}

$lihat = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM pesan WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $lihat = $stmt->fetch();
    if ($lihat && !$lihat['dibaca']) {
        $pdo->prepare('UPDATE pesan SET dibaca = 1 WHERE id = ?')->execute([$lihat['id']]);
        $lihat['dibaca'] = 1;
    }
}

$pesan = $pdo->query('SELECT * FROM pesan ORDER BY dibuat DESC')->fetchAll();
$judul = 'Pesan Masuk';
require 'layout/header.php';
?>
<?php if ($lihat): ?>
    <div class="card">
        <div class="card-head">
            <h3><?= e($lihat['subjek']) ?></h3>
            <a href="pesan.php" class="btn btn-outline btn-sm">Kembali</a>
        </div>
        <p class="small muted" style="margin-bottom:14px">
            Dari <b><?= e($lihat['nama']) ?></b> &lt;<?= e($lihat['email']) ?>&gt; ·
            <?= date('d/m/Y H:i', strtotime($lihat['dibuat'])) ?>
        </p>
        <p style="white-space:pre-line"><?= e($lihat['isi']) ?></p>
        <p class="locked-note" style="margin-top:18px"><?= ikon('lock') ?> Balas pesan langsung dari panel tersedia di versi full.</p>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-head"><h3>Semua Pesan <span class="pill"><?= count($pesan) ?></span></h3></div>
    <table>
        <thead><tr><th width="40"></th><th>Pengirim</th><th>Subjek</th><th width="140">Tanggal</th><th width="120">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($pesan as $p): ?>
            <tr>
                <td><?= $p['dibaca'] ? '' : '<span class="tag-new">•</span>' ?></td>
                <td><b><?= e($p['nama']) ?></b><br><span class="small muted"><?= e($p['email']) ?></span></td>
                <td><a href="pesan.php?id=<?= $p['id'] ?>"><?= e($p['subjek']) ?></a></td>
                <td class="small muted"><?= date('d/m/Y H:i', strtotime($p['dibuat'])) ?></td>
                <td class="aksi">
                    <a class="btn btn-sm btn-outline" href="pesan.php?id=<?= $p['id'] ?>">Baca</a>
                    <form method="post" onsubmit="return confirm('Hapus pesan ini?')">
                        <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pesan): ?><tr><td colspan="5" class="center muted">Belum ada pesan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require 'layout/footer.php'; ?>
