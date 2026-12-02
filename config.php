<?php
/**
 * Website Company Profile - VERSI DEMO (FREE)
 * Dibuat oleh SUKIDEV - Jasa Pembuatan Website & Program Skripsi
 * WA: 0812-2737-4124
 */

session_start();

// ====== KONFIGURASI DATABASE ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'company_profile_demo');
define('DB_USER', 'root');
define('DB_PASS', '');

// ====== INFO APLIKASI ======
define('APP_NAME', 'Company Profile');
define('APP_VERSION', 'DEMO (Free)');

// ====== BATASAN VERSI DEMO ======
define('DEMO_MAX_LAYANAN', 4);
define('DEMO_MAX_ARTIKEL', 3);

// ====== KONTAK SUKIDEV ======
define('SUKIDEV_WA', '6281227374124');
define('SUKIDEV_WA_TAMPIL', '0812-2737-4124');
define('SUKIDEV_WEB', 'https://verdant-concha-bed677.netlify.app');

// Base URL path (sesuaikan jika folder berbeda)
define('BASE', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));
function base_admin()
{
    // posisi admin relatif terhadap halaman saat ini
    return (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? '' : 'admin/';
}

try {
    $dsn = getenv('SPK_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, getenv('SPK_DSN') ? null : DB_USER, getenv('SPK_DSN') ? null : DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('<h3>Koneksi database gagal.</h3><p>Pastikan MySQL (XAMPP) aktif dan database <b>' . DB_NAME .
        '</b> sudah di-import dari file <b>database.sql</b>.</p><small>' . htmlspecialchars($e->getMessage()) . '</small>');
}

require_once __DIR__ . '/functions.php';

$GLOBALS['company'] = $pdo->query('SELECT * FROM company LIMIT 1')->fetch() ?: [];
