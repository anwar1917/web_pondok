<?php
require 'config.php'; auth();
$back = 'pembayaran.php?' . ($_POST['back'] ?? '');
if (post_ok()) {
    $a = $_POST['aksi'] ?? '';
    if ($a === 'bayar') {
        $j = q('SELECT * FROM jenis_pembayaran WHERE id=?', [(int)$_POST['jenis']])->fetch();
        $jml = (int)$_POST['jumlah']; $per = $_POST['periode'] ?? '';
        if ($j && $jml > 0 && preg_match('#^(\d{4}-\d{2}|\d{4}/\d{4})$#', $per)) {
            q('INSERT INTO pembayaran(santri_id,jenis_id,periode,jumlah,tanggal) VALUES(?,?,?,?,CURDATE())', [(int)$_POST['sid'], $j['id'], $per, $jml]);
            $id = $pdo->lastInsertId();
            q('UPDATE pembayaran SET no_struk=? WHERE id=?', ['KW-' . date('Y') . '-' . str_pad($id, 5, '0', STR_PAD_LEFT), $id]);
            go('struk.php?id=' . $id);   // struk langsung tampil setelah pembayaran
        }
    } elseif ($a === 'hapus') { q('DELETE FROM pembayaran WHERE id=?', [(int)$_POST['id']]); flash('Pembayaran dihapus.'); }
    go($back);
}
$fa = (int)($_GET['a'] ?? 0); $fs = trim($_GET['s'] ?? ''); $sid = (int)($_GET['sid'] ?? 0);
$th = (int)($_GET['th'] ?? date('Y')); $ta = $_GET['ta'] ?? tahun_ajaran_now();
if (!preg_match('#^\d{4}/\d{4}$#', $ta)) $ta = tahun_ajaran_now();
$QS = $_SERVER['QUERY_STRING'] ?? '';

function cell($sid, $j, $per, $P, $QS) {
    $rows = $P[$j['id']][$per] ?? []; $paid = array_sum(array_column($rows, 'jumlah')); $sisa = max(0, $j['nominal'] - $paid);
    $st = $sisa ? ($paid ? ['Sebagian', 'g'] : ['Belum', 'p']) : ['Lunas', ''];
    $h = '<div class="cl"><div class="row"><b>' . e($j['nama']) . '</b><span class="tag ' . $st[1] . '">' . $st[0] . '</span></div><div class="mu">' . rp($paid) . ' / ' . rp($j['nominal']) . '</div>';
    foreach ($rows as $r)
        $h .= '<div class="row sm"><span>' . date('d/m', strtotime($r['tanggal'])) . ' · ' . rp($r['jumlah']) . '</span><span><a href="struk.php?id=' . $r['id'] . '" target="_blank">🖨 Struk</a>
        <form method="post" class="inl" onsubmit="return confirm(\'Hapus pembayaran ini?\')">' . cf() . '<input type="hidden" name="back" value="' . e($QS) . '"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="' . $r['id'] . '"><button class="x">×</button></form></span></div>';
    if ($sisa)
        $h .= '<form method="post" class="row">' . cf() . '<input type="hidden" name="back" value="' . e($QS) . '"><input type="hidden" name="aksi" value="bayar"><input type="hidden" name="sid" value="' . $sid . '"><input type="hidden" name="jenis" value="' . $j['id'] . '"><input type="hidden" name="periode" value="' . e($per) . '">
        <input type="number" name="jumlah" value="' . $sisa . '" min="1" max="' . $sisa . '" style="width:110px"><button class="btn sm">Bayar</button></form>';
    return $h . '</div>';
}

$judul = 'Pembayaran'; include 'inc/header.php';
$AS = q('SELECT id,nama FROM asrama ORDER BY id')->fetchAll();
$w = '1=1'; $pr = [];
if ($fa) { $w .= ' AND s.asrama_id=?'; $pr[] = $fa; }
if ($fs !== '') { $w .= ' AND s.nama LIKE ?'; $pr[] = '%' . $fs . '%'; }
$list = q("SELECT s.id,s.nama,s.asrama_id,a.nama an FROM santri s JOIN asrama a ON a.id=s.asrama_id WHERE $w ORDER BY s.asrama_id,s.nama LIMIT 300", $pr)->fetchAll();
$grp = []; foreach ($list as $s) $grp[$s['an']][] = $s;
?>
<form method="get" class="card"><h2>Pilih Santri</h2><div class="row"><select name="a"><option value="0">Semua asrama</option>
<?php foreach ($AS as $a): ?><option value="<?= $a['id'] ?>" <?= $a['id'] == $fa ? 'selected' : '' ?>><?= e($a['nama']) ?></option><?php endforeach; ?></select>
<input name="s" value="<?= e($fs) ?>" placeholder="Cari nama santri"><button class="btn sm">Cari</button></div>
<div class="pl"><?php foreach ($grp as $an => $ss): ?><div class="ph"><b><?= e($an) ?></b> <span class="mu"><?= count($ss) ?> santri</span></div><div class="pg">
<?php foreach ($ss as $s): ?><a class="pi <?= $s['id'] == $sid ? 'on' : '' ?>" href="?sid=<?= $s['id'] ?>&a=<?= $fa ?>&s=<?= urlencode($fs) ?>"><?= e($s['nama']) ?></a><?php endforeach; ?></div><?php endforeach; ?>
<?php if (!$grp): ?><p class="mu">Santri tidak ditemukan.</p><?php endif; ?></div></form>
<?php
$S = $sid ? q('SELECT s.*,a.nama an FROM santri s JOIN asrama a ON a.id=s.asrama_id WHERE s.id=?', [$sid])->fetch() : null;
if (!$S) { echo '<div class="card mu">Pilih santri untuk melihat dan mencatat pembayarannya.</div>'; include 'inc/footer.php'; exit; }
$P = []; foreach (q('SELECT * FROM pembayaran WHERE santri_id=? ORDER BY id', [$sid]) as $r) $P[$r['jenis_id']][$r['periode']][] = $r;
$bul = q("SELECT * FROM jenis_pembayaran WHERE periode='bulanan' ORDER BY urutan")->fetchAll();
$tah = q("SELECT * FROM jenis_pembayaran WHERE periode='tahunan' ORDER BY urutan")->fetchAll();
$base = '?sid=' . $sid . '&a=' . $fa . '&s=' . urlencode($fs);
?>
<div class="card"><h2><?= e($S['nama']) ?></h2><span class="mu">Asrama <?= e($S['an']) ?></span></div>
<div class="card"><div class="row"><h2>Pembayaran Bulanan <?= $th ?></h2><span><a class="chip" href="<?= $base ?>&th=<?= $th - 1 ?>&ta=<?= e($ta) ?>">‹</a> <a class="chip" href="<?= $base ?>&th=<?= $th + 1 ?>&ta=<?= e($ta) ?>">›</a></span></div>
<p class="mu">Isi nominal (otomatis sisa tagihan). Kurangi nominalnya bila santri mencicil, lalu tekan Bayar.</p><div class="grid">
<?php for ($m = 1; $m <= 12; $m++): $per = sprintf('%d-%02d', $th, $m); ?><div class="mc"><b><?= $BL[$m] ?></b>
<?php foreach ($bul as $j) echo cell($sid, $j, $per, $P, $QS); ?></div><?php endfor; ?></div></div>
<?php $y = (int)substr($ta, 0, 4); ?>
<div class="card"><div class="row"><h2>Pembayaran Tahunan</h2><span><?php for ($i = $y - 1; $i <= $y + 1; $i++): $t = $i . '/' . ($i + 1); ?><a class="chip <?= $t == $ta ? 'on' : '' ?>" href="<?= $base ?>&th=<?= $th ?>&ta=<?= $t ?>">TP <?= $t ?></a> <?php endfor; ?></span></div>
<div class="grid"><?php foreach ($tah as $j) echo '<div class="mc">' . cell($sid, $j, $ta, $P, $QS) . '</div>'; ?></div></div>
<?php include 'inc/footer.php'; ?>
