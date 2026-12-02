<?php
require '../config.php';
cek_login();

$jumlah = (int)$pdo->query('SELECT COUNT(*) FROM artikel')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        if ($jumlah >= DEMO_MAX_ARTIKEL) {
            redirect('artikel.php', pesan_limit('artikel', DEMO_MAX_ARTIKEL), 'warning');
        }
        $judul = trim($_POST['judul']);
        $ringkasan = trim($_POST['ringkasan']);
        $isi = trim($_POST['isi']);
        if ($judul === '' || $ringkasan === '' || $isi === '') {
            redirect('artikel.php', 'Semua kolom wajib diisi.', 'danger');
        }
        $pdo->prepare('INSERT INTO artikel (judul, ringkasan, isi, tanggal) VALUES (?,?,?,?)')
            ->execute([$judul, mb_substr($ringkasan, 0, 300), $isi, date('Y-m-d')]);
        redirect('artikel.php', 'Artikel berhasil dipublikasikan.');
    }
    if ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM artikel WHERE id = ?')->execute([(int)$_POST['id']]);
        redirect('artikel.php', 'Artikel berhasil dihapus.');
    }
}

$artikel = get_artikel($pdo);
$judul = 'Kelola Artikel';
require 'layout/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Daftar Artikel <span class="pill"><?= count($artikel) ?> / <?= DEMO_MAX_ARTIKEL ?></span></h3>
    </div>
    <table>
        <thead><tr><th>Judul</th><th width="140">Tanggal</th><th width="150">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($artikel as $a): ?>
            <tr>
                <td><b><?= e($a['judul']) ?></b><br><span class="small muted"><?= e(potong($a['ringkasan'], 80)) ?></span></td>
                <td class="small muted"><?= tanggal_id($a['tanggal']) ?></td>
                <td class="aksi">
                    <a class="btn btn-sm btn-outline" href="../artikel-detail.php?id=<?= $a['id'] ?>" target="_blank">Lihat</a>
                    <span class="btn btn-sm btn-locked"><?= ikon('lock') ?> Edit</span>
                    <form method="post" onsubmit="return confirm('Hapus artikel ini?')">
                        <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$artikel): ?><tr><td colspan="3" class="center muted">Belum ada artikel.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <p class="locked-note" style="margin-top:12px"><?= ikon('lock') ?> Editor teks lengkap (WYSIWYG), gambar sampul, dan edit artikel tersedia di versi full.</p>
</div>

<div class="card">
    <h3>Tulis Artikel Baru</h3>
    <?php if (count($artikel) >= DEMO_MAX_ARTIKEL): ?>
        <div class="alert alert-warning"><?= pesan_limit('artikel', DEMO_MAX_ARTIKEL) ?></div>
    <?php else: ?>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
            <label>Judul</label><input name="judul" required>
            <label>Ringkasan <span class="small muted">(maks. 300 karakter)</span></label>
            <input name="ringkasan" maxlength="300" required>
            <label>Isi Artikel</label><textarea name="isi" style="min-height:180px" required></textarea>
            <button class="btn btn-primary" type="submit">Publikasikan</button>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
