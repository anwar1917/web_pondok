<?php
require 'config.php'; auth();
if (post_ok()) {
    foreach (($_POST['bobot'] ?? []) as $k => $v) q('UPDATE kriteria_saw SET bobot=? WHERE kode=?', [max(0, (int)$v), $k]);
    flash('Bobot disimpan.'); go('saw.php');
}
$kr = q('SELECT * FROM kriteria_saw ORDER BY kode')->fetchAll();
$AS = q('SELECT * FROM asrama ORDER BY id')->fetchAll();
$judul = 'Penilaian SAW'; include 'inc/header.php';
?>
<form method="post" class="card sc"><?= cf() ?><h2>Kriteria dan Bobot</h2><p class="mu">SAW dihitung terpisah di setiap asrama untuk menentukan prioritas keringanan biaya. Bobot dinormalisasi otomatis.</p>
<table><tr><th>Kode</th><th>Kriteria</th><th>Atribut</th><th>Bobot (%)</th></tr>
<?php foreach ($kr as $k): ?><tr><td><?= $k['kode'] ?></td><td><b><?= e($k['nama']) ?></b></td><td><span class="tag <?= $k['atribut'] == 'cost' ? 'g' : '' ?>"><?= $k['atribut'] ?></span></td>
<td><input type="number" min="0" name="bobot[<?= $k['kode'] ?>]" value="<?= $k['bobot'] ?>" style="width:80px"></td></tr><?php endforeach; ?></table><button class="btn" style="margin-top:10px">Simpan Bobot</button></form>
<?php foreach ($AS as $a): $R = saw_rank($a['id']); ?>
<div class="card sc"><h2>Asrama <?= e($a['nama']) ?> <span class="tag <?= $a['jenis'] == 'Putri' ? 'p' : '' ?>"><?= $a['jenis'] ?></span></h2>
<?php if (!$R): ?><p class="mu">Belum ada santri.</p><?php else: ?>
<table><tr><th>Rank</th><th>Santri</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th><th>C5</th><th>Nilai V</th><th>Keterangan</th></tr>
<?php foreach ($R as $i => $r): ?><tr class="<?= $i < 3 ? 'top' : '' ?>"><td><span class="rank"><?= $i + 1 ?></span></td><td><b><?= e($r['nama']) ?></b></td>
<?php for ($c = 1; $c <= 5; $c++): ?><td class="mu"><?= e($OPT[$c][$r['c' . $c]] ?? $r['c' . $c]) ?></td><?php endfor; ?>
<td><b><?= number_format($r['v'], 3) ?></b></td><td><span class="tag <?= $i < 3 ? 'g' : '' ?>"><?= $i < 3 ? 'Prioritas keringanan' : 'Reguler' ?></span></td></tr><?php endforeach; ?></table>
<details><summary>Lihat normalisasi (R)</summary><table><tr><th>Santri</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th><th>C5</th></tr>
<?php foreach ($R as $r): ?><tr><td><?= e($r['nama']) ?></td><?php for ($c = 1; $c <= 5; $c++): ?><td><?= number_format($r['r']['c' . $c], 3) ?></td><?php endfor; ?></tr><?php endforeach; ?></table></details>
<?php endif; ?></div><?php endforeach; ?>
<?php include 'inc/footer.php'; ?>
