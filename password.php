<?php
require 'config.php'; auth();
if (post_ok()) {
    $u = q('SELECT * FROM users WHERE id=?', [$_SESSION['uid']])->fetch();
    if (!password_verify($_POST['lama'] ?? '', $u['password'])) flash('Password lama salah.');
    elseif (strlen($_POST['baru'] ?? '') < 6 || $_POST['baru'] !== ($_POST['ulang'] ?? '')) flash('Password baru minimal 6 karakter dan harus sama dengan ulangannya.');
    else { q('UPDATE users SET password=? WHERE id=?', [password_hash($_POST['baru'], PASSWORD_DEFAULT), $u['id']]); flash('Password berhasil diganti.'); }
    go('password.php');
}
$judul = 'Ganti Password'; include 'inc/header.php';
?><form method="post" class="card" style="max-width:380px"><?= cf() ?>
<p><input type="password" name="lama" placeholder="Password lama" required></p><p><input type="password" name="baru" placeholder="Password baru" required></p><p><input type="password" name="ulang" placeholder="Ulangi password baru" required></p><button class="btn">Simpan</button></form>
<?php include 'inc/footer.php'; ?>
