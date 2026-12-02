<?php

function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function cek_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function redirect($url, $pesan = null, $tipe = 'success')
{
    if ($pesan) {
        $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
    }
    header('Location: ' . $url);
    exit;
}

function flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($f['tipe']) . '">' . $f['pesan'] . '</div>';
    }
    return '';
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function cek_csrf()
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
        die('Token tidak valid. Silakan muat ulang halaman.');
    }
}

function link_wa($pesan = 'Halo SUKIDEV, saya mau unlock versi full website company profile ini')
{
    return 'https://wa.me/' . SUKIDEV_WA . '?text=' . rawurlencode($pesan);
}

function pesan_limit($jenis, $max)
{
    return "Versi DEMO hanya bisa menyimpan maksimal <b>$max $jenis</b>. " .
        '<a href="' . link_wa() . '" target="_blank">Hubungi SUKIDEV</a> untuk unlock tanpa batas.';
}

function potong($teks, $n = 140)
{
    $teks = trim(preg_replace('/\s+/', ' ', strip_tags($teks)));
    return mb_strlen($teks) > $n ? mb_substr($teks, 0, $n) . '…' : $teks;
}

function tanggal_id($tgl)
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tgl);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

/* ================== IKON (SVG garis, profesional) ================== */
function ikon($nama, $kelas = 'ic')
{
    $p = [
        'strategy'  => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'design'    => '<circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 0 0 18M3 12h18"/>',
        'code'      => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4"/>',
        'support'   => '<path d="M21 15a4 4 0 0 1-4 4H8l-5 3V6a3 3 0 0 1 3-3h11a4 4 0 0 1 4 4z"/>',
        'shield'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        'growth'    => '<path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h7v7"/>',
        'phone'     => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8 10a16 16 0 0 0 6 6l1.4-1.4a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'check'     => '<path d="M20 6L9 17l-5-5"/>',
        'lock'      => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'grid'      => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
        'doc'       => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/>',
        'inbox'     => '<path d="M4 13h4l2 3h4l2-3h4"/><path d="M4 13l2-8h12l2 8v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/>',
        'settings'  => '<circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1l2-1.5-2-3.4-2.4 1a7 7 0 0 0-1.7-1l-.3-2.6H9.5l-.3 2.6a7 7 0 0 0-1.7 1l-2.4-1-2 3.4L5 11a7 7 0 0 0 0 2l-2 1.5 2 3.4 2.4-1a7 7 0 0 0 1.7 1l.3 2.6h4.9l.3-2.6a7 7 0 0 0 1.7-1l2.4 1 2-3.4-2-1.5a7 7 0 0 0 .1-1z"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
        'users'     => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 6a3 3 0 0 1 0 6M21 20a6 6 0 0 0-3-5"/>',
        'image'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5L5 20"/>',
    ];
    $d = $p[$nama] ?? '<circle cx="12" cy="12" r="9"/>';
    return '<svg class="' . e($kelas) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
}

/* ================== DATA ================== */
function get_layanan($pdo)
{
    return $pdo->query('SELECT * FROM layanan ORDER BY id')->fetchAll();
}

function get_artikel($pdo, $limit = null)
{
    $sql = 'SELECT * FROM artikel ORDER BY tanggal DESC, id DESC';
    if ($limit) $sql .= ' LIMIT ' . (int)$limit;
    return $pdo->query($sql)->fetchAll();
}
