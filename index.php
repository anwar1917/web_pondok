<?php
require 'config.php'; auth();
$judul = 'Dashboard'; include 'inc/header.php';
$n = q('SELECT COUNT(*) FROM santri')->fetchColumn();
$tot = q('SELECT COALESCE(SUM(jumlah),0) FROM pembayaran')->fetchColumn();
$trx = q('SELECT COUNT(*) FROM pembayaran')->fetchColumn();
$as = q('SELECT a.*, (SELECT COUNT(*) FROM santri s WHERE s.asrama_id=a.id) n,
 (SELECT COALESCE(SUM(p.jumlah),0) FROM pembayaran p JOIN santri s ON s.id=p.santri_id WHERE s.asrama_id=a.id) masuk
 FROM asrama a ORDER BY a.id')->fetchAll();
?>
<div class="grid">
<div class="card st"><span>Jumlah Santri</span><b><?= $n ?></b></div>
<div class="card st"><span>Total Pemasukan</span><b><?= rp($tot) ?></b></div>
<div class="card st"><span>Transaksi</span><b><?= $trx ?></b></div>
<div class="card st"><span>Asrama</span><b><?= count($as) ?></b></div>
</div>
<h2>Pemetaan Per Asrama</h2>
<div class="grid">
<?php foreach ($as as $a): $r = saw_rank($a['id']); ?>
<a class="card as" href="santri.php?a=<?= $a['id'] ?>">
 <div class="row"><h3><?= e($a['nama']) ?></h3><span class="tag <?= $a['jenis'] == 'Putri' ? 'p' : '' ?>"><?= $a['jenis'] ?></span></div>
 <div class="mu">Ketua asrama: <?= $a['ketua'] !== '' ? e($a['ketua']) : 'belum diisi' ?></div>
 <div class="row"><div class="bar"><i style="width:<?= min(100, $a['n'] / max(1, $a['kapasitas']) * 100) ?>%"></i></div><span class="mu"><?= $a['n'] ?>/<?= $a['kapasitas'] ?></span></div>
 <div class="mu">Pemasukan: <b><?= rp($a['masuk']) ?></b></div>
 <div class="mu">Prioritas keringanan: <b class="gold"><?= $r ? e($r[0]['nama']) : '-' ?></b></div>
</a>
<?php endforeach; ?>
</div>
<?php include 'inc/footer.php'; ?>
