<?php
require 'config.php'; auth();
if (post_ok()) {
    $a = $_POST['aksi'] ?? ''; $jk = ($_POST['jenis'] ?? '') === 'Putra' ? 'Putra' : 'Putri';
    if ($a === 'tambah' && trim($_POST['nama']) !== '') {
        q('INSERT INTO asrama(nama,jenis,ketua,kapasitas) VALUES(?,?,?,?)', [trim($_POST['nama']), $jk, trim($_POST['ketua']), max(1, (int)$_POST['kapasitas'])]);
        flash('Asrama ditambahkan.');
    } elseif ($a === 'simpan') {
        q('UPDATE asrama SET nama=?,jenis=?,ketua=?,kapasitas=? WHERE id=?', [trim($_POST['nama']), $jk, trim($_POST['ketua']), max(1, (int)$_POST['kapasitas']), (int)$_POST['id']]);
        flash('Perubahan disimpan.');
    } elseif ($a === 'hapus') {
        try { q('DELETE FROM asrama WHERE id=?', [(int)$_POST['id']]); flash('Asrama dihapus.'); }
        catch (PDOException $ex) { flash('Asrama tidak bisa dihapus karena masih berisi santri.'); }
    }
    go('asrama.php');
}
$judul = 'Asrama'; include 'inc/header.php';
$rows = q('SELECT a.*, (SELECT COUNT(*) FROM santri s WHERE s.asrama_id=a.id) n FROM asrama a ORDER BY a.id')->fetchAll();
?>
<form method="post" class="card"><?= cf() ?><input type="hidden" name="aksi" value="tambah"><h2>Tambah Asrama</h2>
<div class="row"><input name="nama" placeholder="Nama asrama" required><select name="jenis"><option>Putri</option><option>Putra</option></select>
<input name="ketua" placeholder="Ketua asrama"><input type="number" name="kapasitas" value="30" min="1" style="width:90px"><button class="btn">Tambah</button></div></form>
<div class="card sc"><h2>Daftar Asrama</h2><table><tr><th>Nama</th><th>Jenis</th><th>Ketua Asrama</th><th>Kapasitas</th><th>Terisi</th><th></th></tr>
<?php foreach ($rows as $r): $f = 'f' . $r['id']; ?>
<tr><td><input name="nama" form="<?= $f ?>" value="<?= e($r['nama']) ?>" required></td>
<td><select name="jenis" form="<?= $f ?>"><option <?= $r['jenis'] == 'Putri' ? 'selected' : '' ?>>Putri</option><option <?= $r['jenis'] == 'Putra' ? 'selected' : '' ?>>Putra</option></select></td>
<td><input name="ketua" form="<?= $f ?>" value="<?= e($r['ketua']) ?>" placeholder="Isi nama ketua"></td>
<td><input type="number" name="kapasitas" form="<?= $f ?>" value="<?= $r['kapasitas'] ?>" min="1" style="width:80px"></td><td><?= $r['n'] ?></td>
<td><form id="<?= $f ?>" method="post" class="inl"><?= cf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm" name="aksi" value="simpan">Simpan</button></form>
<form method="post" class="inl" onsubmit="return confirm('Hapus asrama ini?')"><?= cf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="x" name="aksi" value="hapus">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php include 'inc/footer.php'; ?>
