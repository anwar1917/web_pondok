<?php
// ====== PENGATURAN DATABASE ======
const DB_HOST = 'localhost';
const DB_NAME = 'sia_pesantren';
const DB_USER = 'root';
const DB_PASS = '';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Jakarta');
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) { die('Koneksi database gagal. Periksa pengaturan di config.php.'); }

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp' . number_format((int)$n, 0, ',', '.'); }
function q($sql, $p = []) { global $pdo; $st = $pdo->prepare($sql); $st->execute($p); return $st; }
function go($u) { header('Location: ' . $u); exit; }
function flash($m) { $_SESSION['flash'] = $m; }
function auth() { if (empty($_SESSION['uid'])) go('login.php'); }
function csrf() { return $_SESSION['csrf'] ?? ($_SESSION['csrf'] = bin2hex(random_bytes(16))); }
function cf() { return '<input type="hidden" name="_t" value="' . csrf() . '">'; }
function post_ok() { return $_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals(csrf(), $_POST['_t'] ?? ''); }

$BL = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// Pilihan nilai kriteria SAW (nilai => keterangan)
$OPT = [
 1 => [1 => 'Di bawah Rp1 juta', 2 => 'Rp1 - 2 juta', 3 => 'Rp2 - 3 juta', 4 => 'Rp3 - 5 juta', 5 => 'Di atas Rp5 juta'],
 2 => [1 => '1 anak', 2 => '2 anak', 3 => '3 anak', 4 => '4 anak', 5 => '5 anak atau lebih'],
 3 => [1 => 'Orang tua lengkap', 3 => 'Yatim atau piatu', 5 => 'Yatim piatu'],
 4 => [1 => 'Selalu lancar', 2 => 'Kadang terlambat', 3 => 'Menunggak 1-3 bulan', 4 => 'Menunggak 4-6 bulan', 5 => 'Menunggak > 6 bulan'],
 5 => [1 => 'Kurang', 2 => 'Cukup', 3 => 'Baik', 4 => 'Baik sekali', 5 => 'Sangat baik'],
];
function opt($i, $v) {
    global $OPT; $l = $OPT[$i]; if (!isset($l[$v])) $l[$v] = 'Nilai ' . $v; ksort($l); $o = '';
    foreach ($l as $k => $t) $o .= '<option value="' . $k . '"' . ($k == $v ? ' selected' : '') . '>' . e($t) . '</option>';
    return $o;
}
function cval($i, $v) { global $OPT; $v = (int)$v; return isset($OPT[$i][$v]) ? $v : 3; }

function tahun_ajaran_now() { $y = (int)date('Y'); $m = (int)date('n'); return $m >= 7 ? $y . '/' . ($y + 1) : ($y - 1) . '/' . $y; }

// Metode SAW: kembalikan santri satu asrama terurut dari nilai V tertinggi
function saw_rank($aid) {
    $kr = q('SELECT * FROM kriteria_saw ORDER BY kode')->fetchAll();
    $s = q('SELECT * FROM santri WHERE asrama_id=?', [$aid])->fetchAll();
    if (!$s) return [];
    $sw = array_sum(array_column($kr, 'bobot')) ?: 1; $mx = $mn = [];
    foreach ($kr as $i => $k) { $c = 'c' . ($i + 1); $v = array_column($s, $c); $mx[$c] = max($v); $mn[$c] = min($v); }
    foreach ($s as &$r) {
        $r['r'] = []; $r['v'] = 0;
        foreach ($kr as $i => $k) {
            $c = 'c' . ($i + 1);
            $n = $k['atribut'] === 'benefit' ? $r[$c] / $mx[$c] : $mn[$c] / $r[$c];
            $r['r'][$c] = $n; $r['v'] += $n * $k['bobot'] / $sw;
        }
    }
    unset($r);
    usort($s, fn($a, $b) => $b['v'] <=> $a['v']);
    return $s;
}
