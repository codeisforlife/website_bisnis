<?php
require '../config.php';
cek_login();
$fitur = trim($_GET['fitur'] ?? '');

$daftar = [
    ['Website publik (beranda, tentang, layanan, artikel, kontak)', true, true],
    ['Login admin', true, true],
    ['Kelola layanan', 'Tambah & hapus (maks. ' . DEMO_MAX_LAYANAN . ')', 'Lengkap, tanpa batas'],
    ['Kelola artikel', 'Tambah & hapus (maks. ' . DEMO_MAX_ARTIKEL . ')', 'Lengkap, tanpa batas'],
    ['Edit konten', false, true],
    ['Editor teks (WYSIWYG)', false, true],
    ['Upload gambar & galeri media', false, true],
    ['Pengaturan perusahaan (nama, logo, kontak)', false, true],
    ['Slider / banner beranda', false, true],
    ['Pengaturan SEO & meta tag', false, true],
    ['Manajemen user & hak akses', false, true],
    ['Balas pesan dari panel', false, true],
    ['Statistik pengunjung', false, true],
    ['Backup & export data', false, true],
    ['Tanpa watermark & banner demo', false, true],
    ['Konten & desain sesuai kebutuhan Anda', false, true],
];

function sel($v)
{
    if ($v === true) return '<span class="yes">✓</span>';
    if ($v === false) return '<span class="no">—</span>';
    return e($v);
}

$pesan_wa = $fitur
    ? "Halo SUKIDEV, saya sudah coba demo website company profile dan ingin unlock fitur \"$fitur\" / versi full."
    : 'Halo SUKIDEV, saya sudah coba demo website company profile dan ingin order versi full.';

$judul = 'Upgrade ke Versi Full';
require 'layout/header.php';
?>
<?php if ($fitur): ?>
    <div class="card upgrade-box">
        <div class="biglock"><?= ikon('lock') ?></div>
        <h3 style="font-size:20px">Fitur "<?= e($fitur) ?>" tersedia di Versi Full</h3>
        <p class="muted" style="margin:8px auto 18px; max-width:480px">Versi demo ini dibuat sebagai contoh. Untuk membuka fitur ini dan fitur lainnya, silakan hubungi SUKIDEV.</p>
        <a class="btn btn-primary" href="<?= link_wa($pesan_wa) ?>" target="_blank"><?= ikon('phone') ?> Hubungi SUKIDEV</a>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Perbandingan Versi Demo vs Full</h3>
    <table class="compare">
        <thead><tr><th>Fitur</th><th class="center" width="150">Demo (Free)</th><th class="center full" width="170">Full (Berbayar)</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $d): ?>
            <tr><td><?= e($d[0]) ?></td><td class="center"><?= sel($d[1]) ?></td><td class="center full"><?= sel($d[2]) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card" style="border-color:var(--accent); background:var(--accent-soft)">
    <h3>SUKIDEV — Jasa Pembuatan Website &amp; Program</h3>
    <p class="small" style="margin-bottom:6px">Spesialis website company profile, sistem informasi, dan program skripsi (PHP Native, Laravel, JS, React).</p>
    <p class="small" style="margin-bottom:16px">Harga menyesuaikan kebutuhan. Promo mahasiswa: bawa 1 teman, dapat 1 jasa gratis.</p>
    <a class="btn btn-primary" href="<?= link_wa($pesan_wa) ?>" target="_blank"><?= ikon('phone') ?> Chat WhatsApp <?= SUKIDEV_WA_TAMPIL ?></a>
    <a class="btn btn-outline" href="<?= SUKIDEV_WEB ?>" target="_blank">Kunjungi Website</a>
</div>
<?php require 'layout/footer.php'; ?>
