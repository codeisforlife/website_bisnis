<?php
require '../config.php';

if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama']];
        redirect('index.php', 'Selamat datang kembali, ' . e($user['nama']) . '.');
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-admin">
    <div class="login-card">
        <div class="mark">N</div>
        <h2>Admin Panel</h2>
        <p class="sub">Masuk untuk mengelola konten website</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Username</label>
            <input name="username" required autofocus>
            <label>Password</label>
            <input type="password" name="password" required>
            <button class="btn btn-primary" style="width:100%; justify-content:center" type="submit">Masuk</button>
        </form>
        <p class="hint">Akun demo: <b>admin</b> / <b>admin</b></p>
    </div>
</div>
</body>
</html>
