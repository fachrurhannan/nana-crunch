<?php
/**
 * Pemeriksa instalasi Nana Crunch (mandiri, tidak memakai CodeIgniter).
 * Buka: http://localhost/NAMA-FOLDER-ANDA/cek.php
 * HAPUS file ini setelah semuanya hijau.
 */
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '1');
if (function_exists('mysqli_report')) { mysqli_report(MYSQLI_REPORT_OFF); }

$rows = array();
function row(&$rows, $label, $ok, $detail = '') { $rows[] = array($label, $ok, $detail); }

// 1. PHP & ekstensi
row($rows, 'Versi PHP (butuh 7.3+)', version_compare(PHP_VERSION, '7.3.0', '>='), PHP_VERSION);
foreach (array('mysqli', 'mbstring', 'json', 'session') as $ext) {
	row($rows, 'Ekstensi '.$ext, extension_loaded($ext), extension_loaded($ext) ? 'aktif' : 'AKTIFKAN di php.ini');
}
row($rows, 'Fungsi password_hash', function_exists('password_hash'), '');

// 2. Folder tulis
$dirs = array('application/cache/sessions', 'application/logs', 'uploads/products');
foreach ($dirs as $d) {
	$path = __DIR__.'/'.$d;
	row($rows, 'Folder dapat ditulis: '.$d, is_dir($path) && is_writable($path), is_dir($path) ? '' : 'folder tidak ada');
}

// 3. Rewrite
$htaccess = is_file(__DIR__.'/.htaccess');
row($rows, 'File .htaccess ada', $htaccess, $htaccess ? '' : 'Salin .htaccess ikut folder ini');
$mod = function_exists('apache_get_modules') ? in_array('mod_rewrite', apache_get_modules(), TRUE) : NULL;
row($rows, 'mod_rewrite Apache', $mod === NULL ? TRUE : $mod, $mod === NULL ? 'tidak bisa dicek di sini (normal di XAMPP)' : ($mod ? 'aktif' : 'NONAKTIF: aktifkan rewrite_module di httpd.conf'));

// 4. Database
define('BASEPATH', __DIR__.'/system/');
define('ENVIRONMENT', 'development');
$db = array();
$active_group = 'default';
include __DIR__.'/application/config/database.php';
$cfg = isset($db[$active_group]) ? $db[$active_group] : array();
$link = NULL;
if (extension_loaded('mysqli') && $cfg) {
	$link = @mysqli_connect($cfg['hostname'], $cfg['username'], $cfg['password']);
	row($rows, 'Koneksi MySQL ('.$cfg['hostname'].', user '.$cfg['username'].')', (bool) $link, $link ? 'terhubung' : mysqli_connect_error().' - nyalakan MySQL di XAMPP / cek user & password di application/config/database.php');
	if ($link) {
		$sel = @mysqli_select_db($link, $cfg['database']);
		row($rows, 'Database "'.$cfg['database'].'"', $sel, $sel ? 'ada' : 'BELUM ADA: import database/bajuu_pos.sql lewat phpMyAdmin (tab Import)');
		if ($sel) {
			mysqli_set_charset($link, 'utf8mb4');
			foreach (array('users', 'categories', 'products', 'product_sizes', 'orders', 'order_items', 'role_permissions', 'returns', 'stock_audits', 'store_settings') as $t) {
				$r = @mysqli_query($link, 'SELECT COUNT(*) AS n FROM `'.$t.'`');
				$n = $r ? mysqli_fetch_assoc($r) : NULL;
				row($rows, 'Tabel '.$t, (bool) $n, $n ? $n['n'].' baris' : 'tidak ada: import ulang database/bajuu_pos.sql');
			}
			$r = @mysqli_query($link, "SELECT username, password, role FROM users WHERE username IN ('admin','manager','kasir')");
			if ($r) {
				while ($u = mysqli_fetch_assoc($r)) {
					$pw = $u['username'].'123';
					$ok = password_verify($pw, $u['password']);
					row($rows, 'Login '.$u['username'].' ('.$u['role'].')', $ok, $ok ? 'password bawaan cocok' : 'password sudah diganti / tidak cocok dengan bawaan');
				}
			}
			$c = @mysqli_query($link, "SHOW COLUMNS FROM orders LIKE 'discount'");
			row($rows, 'Skema terbaru (kolom orders.discount)', $c && mysqli_num_rows($c) > 0, 'jika gagal, import ulang database/bajuu_pos.sql');
		}
	}
}

// 5. Uji halaman (website membuka dirinya sendiri dan membaca pesan error)
function http_probe($url) {
	$status = 0; $body = '';
	if (function_exists('curl_init')) {
		$ch = curl_init($url);
		curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_FOLLOWLOCATION => FALSE, CURLOPT_TIMEOUT => 20, CURLOPT_SSL_VERIFYPEER => FALSE, CURLOPT_SSL_VERIFYHOST => 0));
		$body = curl_exec($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		if ($body === FALSE) { $body = 'curl: '.curl_error($ch); }
		curl_close($ch);
	} else {
		$ctx = stream_context_create(array('http' => array('ignore_errors' => TRUE, 'follow_location' => 0, 'timeout' => 20)));
		$body = @file_get_contents($url, FALSE, $ctx);
		if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) { $status = (int) $m[1]; }
		if ($body === FALSE) { $body = 'Tidak bisa membuka URL (allow_url_fopen mati?)'; }
	}
	return array($status, (string) $body);
}
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$base_url = $scheme.'://'.$_SERVER['HTTP_HOST'].$dir;
$pages = array('' => 'Beranda', 'produk' => 'Katalog', 'produk/detail/1' => 'Detail produk', 'login' => 'Login', 'daftar' => 'Daftar', 'keranjang' => 'Keranjang', 'cek-pesanan' => 'Lacak pesanan', 'rewards' => 'Rewards (harus redirect ke login)', 'admin' => 'Admin (harus redirect ke login)');
foreach ($pages as $path => $label) {
	$url = $base_url.'/index.php/'.$path;
	list($code, $body) = http_probe($url);
	$err = '';
	if (preg_match('/(A PHP Error was encountered|Fatal error|Parse error|Uncaught|Database Error|An Error Was Encountered|Unable to|Call to undefined|Class .* not found|Error Number)/i', $body, $m, PREG_OFFSET_CAPTURE)) {
		$txt = preg_replace('/\s+/', ' ', strip_tags(substr($body, max(0, $m[0][1] - 20), 1500)));
		$err = substr($txt, 0, 520);
	}
	$ok = ($err === '') && ($code === 200 || $code === 302 || $code === 301);
	row($rows, 'Halaman '.$label.' (/'.$path.')', $ok, 'HTTP '.$code.($err !== '' ? ' | ERROR: '.$err : ($code === 404 ? ' | 404: cek mod_rewrite/URL' : '')));
}

$all_ok = TRUE;
foreach ($rows as $r) { if (!$r[1]) { $all_ok = FALSE; } }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Cek Instalasi - Bajuu POS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{background:#0b0b0c;color:#ece6d6;font-family:system-ui,Segoe UI,Arial,sans-serif;margin:0;padding:24px}
.box{max-width:820px;margin:auto;background:#141312;border:1px solid #3a3322;border-radius:14px;padding:24px}
h1{color:#f3d98b;margin-top:0;font-size:1.4rem}
table{width:100%;border-collapse:collapse}td{padding:8px 6px;border-bottom:1px solid #2a2619;vertical-align:top;font-size:.93rem}
.ok{color:#6fd18b;font-weight:700}.no{color:#ff7b7b;font-weight:700}.d{color:#a39b86}
.banner{padding:12px 14px;border-radius:10px;margin:14px 0}.g{background:#14261a;border:1px solid #245a36}.r{background:#2a1415;border:1px solid #6b2226}
a{color:#d4af37}
</style></head><body><div class="box">
<h1>Cek Instalasi Bajuu POS</h1>
<p class="d">Jika ada baris GAGAL, salin teks baris itu (terutama bagian ERROR) dan kirim ke pembuat untuk diperbaiki.</p>
<?php if ($all_ok): ?>
<div class="banner g">Semua pemeriksaan lulus. <a href="./">Buka website</a>. Setelah itu <strong>hapus file cek.php</strong>.</div>
<?php else: ?>
<div class="banner r">Ada yang perlu diperbaiki (baris merah di bawah). Perbaiki lalu muat ulang halaman ini.</div>
<?php endif; ?>
<table>
<?php foreach ($rows as $r): ?>
<tr><td><?php echo htmlspecialchars($r[0]); ?></td><td class="<?php echo $r[1] ? 'ok' : 'no'; ?>"><?php echo $r[1] ? 'OK' : 'GAGAL'; ?></td><td class="d"><?php echo htmlspecialchars($r[2]); ?></td></tr>
<?php endforeach; ?>
</table>
</div></body></html>
