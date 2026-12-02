<?php
require 'config.php';
$c = $GLOBALS['company'];

$ok = false;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($nama === '' || $email === '' || $subjek === '' || $isi === '') {
        $err = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Format email tidak valid.';
    } else {
        $pdo->prepare('INSERT INTO pesan (nama, email, subjek, isi, dibuat) VALUES (?,?,?,?,?)')
            ->execute([$nama, $email, $subjek, $isi, date('Y-m-d H:i:s')]);
        $ok = true;
    }
}

$judul = 'Kontak';
require 'layout/public-header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <div class="crumb"><a href="index.php">Beranda</a> / Kontak</div>
    </div>
</section>

<section>
    <div class="container">
        <div class="contact-grid">
            <div>
                <div class="sec-head" style="margin-bottom:28px">
                    <h2 style="font-size:24px">Informasi Kontak</h2>
                    <p>Kami senang mendengar dari Anda. Hubungi kami melalui kanal berikut.</p>
                </div>
                <div class="info-item"><div class="ico"><?= ikon('pin') ?></div><div><b>Alamat</b><span><?= e($c['alamat']) ?></span></div></div>
                <div class="info-item"><div class="ico"><?= ikon('phone') ?></div><div><b>Telepon</b><span><?= e($c['telepon']) ?></span></div></div>
                <div class="info-item"><div class="ico"><?= ikon('mail') ?></div><div><b>Email</b><span><?= e($c['email']) ?></span></div></div>
                <div class="info-item"><div class="ico"><?= ikon('clock') ?></div><div><b>Jam Operasional</b><span><?= e($c['jam']) ?></span></div></div>
            </div>
            <div>
                <div class="svc" style="padding:30px">
                    <h3 style="margin-bottom:18px">Kirim Pesan</h3>
                    <?php if ($ok): ?>
                        <div class="alert alert-success">Terima kasih, pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.</div>
                    <?php elseif ($err): ?>
                        <div class="alert alert-danger"><?= e($err) ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <?= csrf_field() ?>
                        <div class="field-grid">
                            <div><label>Nama</label><input name="nama" required></div>
                            <div><label>Email</label><input type="email" name="email" required></div>
                        </div>
                        <label>Subjek</label>
                        <input name="subjek" required>
                        <label>Pesan</label>
                        <textarea name="isi" required></textarea>
                        <button class="btn btn-primary" type="submit">Kirim Pesan <?= ikon('arrow') ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require 'layout/public-footer.php'; ?>
