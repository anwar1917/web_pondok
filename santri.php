<?php
require 'config.php'; auth();
if (post_ok()) {
    $a = $_POST['aksi'] ?? ''; $c = [];
    for ($i = 1; $i <= 5; $i++) $c[] = cval($i, $_POST['c' . $i] ?? 3);
    if ($a === 'tambah' && trim($_POST['nama']) !== '') {
        q('INSERT INTO santri(nama,asrama_id,c1,c2,c3,c4,c5) VALUES(?,?,?,?,?,?,?)', array_merge([trim($_POST['nama']), (int)$_POST['asrama']], $c));
        flash('Santri ditambahkan.');
    } elseif ($a === 'simpan') {
        q('UPDATE santri SET nama=?,asrama_id=?,c1=?,c2=?,c3=?,c4=?,c5=? WHERE id=?', array_merge([trim($_POST['nama']), (int)$_POST['asrama']], $c, [(int)$_POST['id']]));
        flash('Perubahan disimpan.');
    } elseif ($a === 'hapus') {
        try { q('DELETE FROM santri WHERE id=?', [(int)$_POST['id']]); flash('Santri dihapus.'); }
        catch (PDOException $ex) { flash('Santri tidak bisa dihapus karena sudah punya riwayat pembayaran.'); }
    }
    go('santri.php?' . http_build_query(['a' => $_POST['fa'] ?? '', 's' => $_POST['fs'] ?? '', 'p' => $_POST['fp'] ?? 1]));
}
$fa = (int)($_GET['a'] ?? 0); $fs = trim($_GET['s'] ?? ''); $p = max(1, (int)($_GET['p'] ?? 1)); $per = 50;
$w = '1=1'; $pr = [];
if ($fa) { $w .= ' AND asrama_id=?'; $pr[] = $fa; }
if ($fs !== '') { $w .= ' AND nama LIKE ?'; $pr[] = '%' . $fs . '%'; }
$tot = (int)q("SELECT COUNT(*) FROM santri WHERE $w", $pr)->fetchColumn();
$rows = q("SELECT * FROM santri WHERE $w ORDER BY asrama_id, nama LIMIT $per OFFSET " . (($p - 1) * $per), $pr)->fetchAll();
$AS = q('SELECT id,nama FROM asrama ORDER BY id')->fetchAll();
$asopt = function ($sel) use ($AS) { $o = ''; foreach ($AS as $a) $o .= '<option value="' . $a['id'] . '"' . ($a['id'] == $sel ? ' selected' : '') . '>' . e($a['nama']) . '</option>'; return $o; };
$hid = '<input type="hidden" name="fa" value="' . $fa . '"><input type="hidden" name="fs" value="' . e($fs) . '"><input type="hidden" name="fp" value="' . $p . '">';
$judul = 'Data Santri'; include 'inc/header.php';
?>
<form method="post" class="card"><?= cf() ?><input type="hidden" name="aksi" value="tambah"><h2>Tambah Santri</h2>
<div class="row"><input name="nama" placeholder="Nama santri" required><select name="asrama"><?= $asopt($fa) ?></select></div>
<h3 class="sub">Data Penilaian SAW</h3><div class="grid sm">
<?php $nm = ['Penghasilan orang tua', 'Jumlah tanggungan', 'Status orang tua', 'Riwayat tunggakan', 'Prestasi dan kedisiplinan']; $df = [3, 3, 1, 1, 3];
for ($i = 1; $i <= 5; $i++): ?><label class="mu"><?= $nm[$i - 1] ?><select name="c<?= $i ?>"><?= opt($i, $df[$i - 1]) ?></select></label><?php endfor; ?></div>
<button class="btn">Tambah Santri</button></form>
<form method="get" class="card row"><select name="a"><option value="0">Semua asrama</option><?= $asopt($fa) ?></select><input name="s" value="<?= e($fs) ?>" placeholder="Cari nama santri"><button class="btn sm">Cari</button></form>
<div class="card sc"><h2>Daftar Santri (<?= $tot ?>)</h2><table><tr><th>Nama</th><th>Asrama</th><th>Penghasilan</th><th>Tanggungan</th><th>Status Ortu</th><th>Tunggakan</th><th>Prestasi</th><th></th></tr>
<?php foreach ($rows as $r): $f = 'r' . $r['id']; ?>
<tr><td><input name="nama" form="<?= $f ?>" value="<?= e($r['nama']) ?>" required></td><td><select name="asrama" form="<?= $f ?>"><?= $asopt($r['asrama_id']) ?></select></td>
<?php for ($i = 1; $i <= 5; $i++): ?><td><select name="c<?= $i ?>" form="<?= $f ?>"><?= opt($i, $r['c' . $i]) ?></select></td><?php endfor; ?>
<td><form id="<?= $f ?>" method="post" class="inl"><?= cf() . $hid ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm" name="aksi" value="simpan">Simpan</button></form>
<form method="post" class="inl" onsubmit="return confirm('Hapus santri ini?')"><?= cf() . $hid ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="x" name="aksi" value="hapus">Hapus</button></form></td></tr>
<?php endforeach; ?></table>
<div class="pager"><?php for ($i = 1; $i <= max(1, ceil($tot / $per)); $i++): ?><a class="chip <?= $i == $p ? 'on' : '' ?>" href="?a=<?= $fa ?>&s=<?= urlencode($fs) ?>&p=<?= $i ?>"><?= $i ?></a><?php endfor; ?></div></div>
<?php include 'inc/footer.php'; ?>
