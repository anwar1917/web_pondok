<?php
require 'config.php'; auth();
$r = q('SELECT p.*, s.nama sn, a.nama an, j.nama jn, j.periode jp, j.nominal
 FROM pembayaran p JOIN santri s ON s.id=p.santri_id JOIN asrama a ON a.id=s.asrama_id JOIN jenis_pembayaran j ON j.id=p.jenis_id WHERE p.id=?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$r) die('Struk tidak ditemukan.');
$tot = (int)q('SELECT SUM(jumlah) FROM pembayaran WHERE santri_id=? AND jenis_id=? AND periode=?', [$r['santri_id'], $r['jenis_id'], $r['periode']])->fetchColumn();
$per = $r['jp'] === 'bulanan' ? $BL[(int)substr($r['periode'], 5, 2)] . ' ' . substr($r['periode'], 0, 4) : 'TP ' . $r['periode'];
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Struk <?= e($r['no_struk']) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body class="lg"><div class="rcw"><div class="rcp">
<div class="c"><img src="assets/logo.png" alt="" style="width:46px"><br><b>PONDOK PESANTREN<br>NAHDHATUL ARIFIN</b><br>Ambulu, Jember</div><hr>
<div class="c"><b>STRUK PEMBAYARAN</b></div>
<div class="r"><span>No</span><span><?= e($r['no_struk']) ?></span></div><div class="r"><span>Tanggal</span><span><?= date('d/m/Y', strtotime($r['tanggal'])) ?></span></div><hr>
<div class="r"><span>Santri</span><b><?= e($r['sn']) ?></b></div><div class="r"><span>Asrama</span><span><?= e($r['an']) ?></span></div>
<div class="r"><span>Pembayaran</span><span><?= e($r['jn']) ?></span></div><div class="r"><span>Periode</span><span><?= e($per) ?></span></div><hr>
<div class="r"><b>DIBAYAR</b><b><?= rp($r['jumlah']) ?></b></div>
<div class="r"><span>Total terbayar</span><span><?= rp($tot) ?></span></div><div class="r"><span>Tagihan</span><span><?= rp($r['nominal']) ?></span></div>
<div class="r"><b><?= $tot >= $r['nominal'] ? 'LUNAS' : 'SISA' ?></b><b><?= $tot >= $r['nominal'] ? '' : rp($r['nominal'] - $tot) ?></b></div><hr>
<div class="c">Bendahara<br><br><br>( ................ )<br><br>Terima kasih</div></div>
<div class="row np" style="justify-content:center;margin-top:12px"><button class="btn" onclick="window.print()">🖨 Cetak</button><a class="chip" href="pembayaran.php?sid=<?= $r['santri_id'] ?>">Kembali</a></div></div></body></html>
