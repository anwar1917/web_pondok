<?php
require 'config.php';
if (q('SELECT COUNT(*) FROM users')->fetchColumn() == 0)
    q("INSERT INTO users(username,password,nama) VALUES('admin',?,'Administrator')", [password_hash('admin123', PASSWORD_DEFAULT)]);
$err = '';
if (post_ok()) {
    $u = q('SELECT * FROM users WHERE username=?', [trim($_POST['username'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        $_SESSION['nama'] = $u['nama'];
        go('index.php');
    }
    $err = 'Username atau password salah.';
}
?><!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#0d5a3a">
    <title>Masuk · SIA Pesantren</title>
    <link rel="icon" href="assets/logo.png">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="lg">
    <form method="post" class="card login"><?= cf() ?><img src="assets/logo.png" alt="Logo Pondok Pesantren Nahdhatul Arifin">
        <h2>Administrasi Pondok Pesantren<br>Nahdhatul Arifin</h2>
        <?php if ($err): ?>
            <div class="flash err"><?= e($err) ?></div><?php endif; ?>
        <input name="username" placeholder="Username" required autofocus><input type="password" name="password"
            placeholder="Password" required><button class="btn">Masuk</button>
    </form>
</body>

</html>
