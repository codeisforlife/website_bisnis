<?php
require '../config.php';
cek_login();

$jumlah = (int)$pdo->query('SELECT COUNT(*) FROM layanan')->fetchColumn();
$ikonPilihan = ['strategy' => 'Strategi', 'code' => 'Pengembangan', 'design' => 'Desain', 'support' => 'Dukungan', 'shield' => 'Keamanan', 'growth' => 'Pertumbuhan', 'grid' => 'Umum'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        if ($jumlah >= DEMO_MAX_LAYANAN) {
            redirect('layanan.php', pesan_limit('layanan', DEMO_MAX_LAYANAN), 'warning');
        }
        $judul = trim($_POST['judul']);
        $deskripsi = trim($_POST['deskripsi']);
        $ikonp = array_key_exists($_POST['ikon'] ?? '', $ikonPilihan) ? $_POST['ikon'] : 'grid';
        if ($judul === '' || $deskripsi === '') {
            redirect('layanan.php', 'Judul dan deskripsi wajib diisi.', 'danger');
        }
        $pdo->prepare('INSERT INTO layanan (judul, deskripsi, ikon) VALUES (?,?,?)')->execute([$judul, $deskripsi, $ikonp]);
        redirect('layanan.php', 'Layanan berhasil ditambahkan.');
    }
    if ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM layanan WHERE id = ?')->execute([(int)$_POST['id']]);
        redirect('layanan.php', 'Layanan berhasil dihapus.');
    }
}

$layanan = get_layanan($pdo);
$judul = 'Kelola Layanan';
require 'layout/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Daftar Layanan <span class="pill"><?= count($layanan) ?> / <?= DEMO_MAX_LAYANAN ?></span></h3>
    </div>
    <table>
        <thead><tr><th width="60">Ikon</th><th>Judul</th><th>Deskripsi</th><th width="150">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($layanan as $l): ?>
            <tr>
                <td style="color:var(--accent)"><?= ikon($l['ikon']) ?></td>
                <td><b><?= e($l['judul']) ?></b></td>
                <td class="small muted"><?= e(potong($l['deskripsi'], 90)) ?></td>
                <td class="aksi">
                    <span class="btn btn-sm btn-locked"><?= ikon('lock') ?> Edit</span>
                    <form method="post" onsubmit="return confirm('Hapus layanan ini?')">
                        <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $l['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$layanan): ?><tr><td colspan="4" class="center muted">Belum ada layanan.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <p class="locked-note" style="margin-top:12px"><?= ikon('lock') ?> Fitur <b>edit</b> dan <b>upload gambar</b> tersedia di versi full.</p>
</div>

<div class="card">
    <h3>Tambah Layanan</h3>
    <?php if (count($layanan) >= DEMO_MAX_LAYANAN): ?>
        <div class="alert alert-warning"><?= pesan_limit('layanan', DEMO_MAX_LAYANAN) ?></div>
    <?php else: ?>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
            <div class="field-grid">
                <div><label>Judul Layanan</label><input name="judul" required></div>
                <div><label>Ikon</label><select name="ikon">
                    <?php foreach ($ikonPilihan as $k => $v): ?><option value="<?= $k ?>"><?= e($v) ?></option><?php endforeach; ?>
                </select></div>
            </div>
            <label>Deskripsi</label>
            <textarea name="deskripsi" required></textarea>
            <button class="btn btn-primary" type="submit">Simpan Layanan</button>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
