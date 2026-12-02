<?php
require '../config.php';
cek_login();
$c = $GLOBALS['company'];

// Versi demo: pengaturan perusahaan hanya bisa dilihat, tidak bisa disimpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    redirect('premium.php?fitur=Pengaturan+Perusahaan');
}

$judul = 'Pengaturan Perusahaan';
require 'layout/header.php';
?>
<div class="card" style="border-color:var(--warn-line); background:var(--warn-bg)">
    <p class="small locked-note" style="color:var(--warn-ink)"><?= ikon('lock') ?>
        Pada versi demo, pengaturan di bawah hanya dapat dilihat. Penyimpanan perubahan, ganti logo, dan pengaturan SEO
        tersedia di versi full. <a href="<?= link_wa() ?>" target="_blank">Hubungi SUKIDEV</a>.</p>
</div>

<div class="card">
    <h3>Identitas Perusahaan</h3>
    <form method="post" class="disabled-form">
        <div class="field-grid">
            <div><label>Nama Perusahaan</label><input value="<?= e($c['nama']) ?>" disabled></div>
            <div><label>Tagline</label><input value="<?= e($c['tagline']) ?>" disabled></div>
        </div>
        <label>Tentang</label><textarea disabled><?= e($c['tentang']) ?></textarea>
        <div class="field-grid">
            <div><label>Telepon</label><input value="<?= e($c['telepon']) ?>" disabled></div>
            <div><label>Email</label><input value="<?= e($c['email']) ?>" disabled></div>
        </div>
        <label>Alamat</label><input value="<?= e($c['alamat']) ?>" disabled>
        <label>Jam Operasional</label><input value="<?= e($c['jam']) ?>" disabled>
        <a href="premium.php?fitur=Pengaturan+Perusahaan" class="btn btn-locked"><?= ikon('lock') ?> Simpan (versi full)</a>
    </form>
</div>
<?php require 'layout/footer.php'; ?>
