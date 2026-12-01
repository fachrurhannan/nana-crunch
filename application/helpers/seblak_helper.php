<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('rupiah')) {
	function rupiah($n)
	{
		return 'Rp '.number_format((float) $n, 0, ',', '.');
	}
}

if (!function_exists('product_image')) {
	/**
	 * URL gambar produk, atau NULL bila belum ada gambar.
	 * Foto asli menang: jika di uploads/products ada file dengan nama dasar yang sama
	 * (mis. gyudon.jpg / .jpeg / .png / .webp), file itu dipakai menggantikan ilustrasi (gyudon.svg).
	 */
	function product_image($file)
	{
		if (!$file) {
			return NULL;
		}
		if (strpos($file, 'uploads/') === 0 && is_file(FCPATH.$file)) {
			return base_url(implode('/', array_map('rawurlencode', explode('/', $file))));
		}
		$dir  = FCPATH.'uploads/products/';
		$base = pathinfo($file, PATHINFO_FILENAME);
		foreach (array('jpg', 'jpeg', 'png', 'webp') as $ext) {
			if (is_file($dir.$base.'.'.$ext)) {
				return base_url('uploads/products/'.$base.'.'.$ext);
			}
		}
		if (is_file($dir.$file)) {
			return base_url('uploads/products/'.$file);
		}
		return NULL;
	}
}

if (!function_exists('status_label')) {
	function status_label($status)
	{
		$map = array(
			'pending'  => array('Menunggu', 'warning text-dark'),
			'menunggu_konfirmasi' => array('Menunggu Konfirmasi', 'warning text-dark'),
			'siap_diambil' => array('Siap Diambil / Dikirim', 'primary'),
			'diproses' => array('Diproses', 'info text-dark'),
			'selesai'  => array('Selesai', 'success'),
			'batal'    => array('Dibatalkan', 'danger'),
		);
		return isset($map[$status]) ? $map[$status] : array($status, 'secondary');
	}
}

if (!function_exists('status_badge')) {
	function status_badge($status)
	{
		$l = status_label($status);
		return '<span class="badge bg-'.$l[1].'">'.html_escape($l[0]).'</span>';
	}
}

if (!function_exists('status_pill')) {
	/** Lencana status untuk panel staf (Tailwind). */
	function status_pill($status)
	{
		$l = status_label($status);
		$map = array(
			'success'   => 'bg-emerald-500/15 text-emerald-400',
			'warning'   => 'bg-[#ffb300]/15 text-[#ffb300]',
			'danger'    => 'bg-[#e5252a]/15 text-[#ff5a5f]',
			'info'      => 'bg-sky-500/15 text-sky-400',
			'primary'   => 'bg-sky-500/15 text-sky-400',
			'secondary' => 'bg-slate-500/15 text-slate-400',
			'dark'      => 'bg-slate-500/15 text-slate-400',
		);
		$cls = isset($map[$l[1]]) ? $map[$l[1]] : $map['secondary'];
		return '<span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide '.$cls.'">'.html_escape($l[0]).'</span>';
	}
}

if (!function_exists('site')) {
	/** Ambil pengaturan toko dari config.php */
	function site($key)
	{
		$CI =& get_instance();
		return $CI->config->item('site_'.$key);
	}
}

if (!function_exists('store_setting')) {
	function store_setting($key, $default = '')
	{
		static $cache = array();
		if (!array_key_exists($key, $cache)) {
			$CI =& get_instance();
			$row = $CI->db->select('setting_value')
				->get_where('store_settings', array('setting_key' => $key))
				->row();
			$cache[$key] = $row ? $row->setting_value : $default;
		}
		return $cache[$key];
	}
}

if (!function_exists('slugify')) {
	function slugify($text)
	{
		$text = strtolower(trim($text));
		$text = preg_replace('/[^a-z0-9]+/', '-', $text);
		return trim($text, '-');
	}
}


if (!function_exists('order_types')) {
	function order_types()
	{
		return array(
			'instore'  => 'Beli di Toko (Kasir)',
			'pickup'   => 'Ambil di Toko',
			'delivery' => 'Dikirim',
		);
	}
}

if (!function_exists('order_type_label')) {
	function order_type_label($t)
	{
		$l = order_types();
		return isset($l[$t]) ? $l[$t] : $t;
	}
}


if (!function_exists('member_tier')) {
	/** Tingkat keanggotaan berdasarkan poin. */
	function member_tier($points)
	{
		$points = (int) $points;
		$tiers = array(
			array('Pisang Muda', 0),
			array('Pisang Matang', 100),
			array('Pisang Emas', 300),
			array('Pisang Raja', 700),
		);
		$idx = 0;
		foreach ($tiers as $i => $t) {
			if ($points >= $t[1]) {
				$idx = $i;
			}
		}
		$next = isset($tiers[$idx + 1]) ? $tiers[$idx + 1] : NULL;
		$out = new stdClass();
		$out->name     = $tiers[$idx][0];
		$out->next     = $next ? $next[0] : NULL;
		$out->next_at  = $next ? $next[1] : NULL;
		$out->remaining = $next ? $next[1] - $points : 0;
		$span = $next ? ($next[1] - $tiers[$idx][1]) : 1;
		$out->percent  = $next ? (int) floor((($points - $tiers[$idx][1]) / $span) * 100) : 100;
		return $out;
	}
}

if (!function_exists('tracker_steps')) {
	/** Langkah pelacakan pesanan. Return array(label, ikon, state: done|active|todo). */
	function tracker_steps($status, $order_type)
	{
		$stepmap = array('pending' => 0, 'menunggu_konfirmasi' => 0, 'diproses' => 1, 'siap_diambil' => 1, 'selesai' => 2);
		$pos  = isset($stepmap[$status]) ? $stepmap[$status] : FALSE;
		$last = ($order_type === 'delivery') ? 'Dikirim / Selesai' : 'Siap Diambil / Selesai';
		$defs = array(
			array('Pesanan Diterima', 'bi-check-circle'),
			array('Sedang Dikemas', 'bi-box-seam'),
			array($last, $order_type === 'delivery' ? 'bi-bicycle' : 'bi-bag-check'),
		);
		$steps = array();
		foreach ($defs as $i => $d) {
			if ($pos === FALSE) {
				$state = 'todo';
			} elseif ($i < $pos || ($i === $pos && $status === 'selesai')) {
				$state = 'done';
			} elseif ($i === $pos) {
				$state = 'active';
			} else {
				$state = 'todo';
			}
			$steps[] = array($d[0], $d[1], $state);
		}
		return $steps;
	}
}

if (!function_exists('payment_label')) {
	function payment_label($m)
	{
		$map = array('kasir' => 'Bayar di Kasir (Tunai)', 'qris' => 'QRIS / Transfer', 'transfer' => 'QRIS / Transfer');
		return isset($map[$m]) ? $map[$m] : $m;
	}
}

if (!function_exists('size_list')) {
	/** Kemasan yang dijual (saat ini hanya 100 gram). Kunci tetap bernama 'size' agar keranjang & stok tidak berubah. */
	function size_list()
	{
		return array('100G');
	}
}

if (!function_exists('item_label')) {
	/** Nama item pesanan + ukuran, mis. "Keripik Pisang Balado (Kemasan 100g)". */
	function item_label($item)
	{
		$name = isset($item->product_name) ? $item->product_name : 'Produk';
		$size = isset($item->size) ? trim((string) $item->size) : '';
		return $size !== '' ? $name.' (Kemasan '.strtolower($size).')' : $name;
	}
}


if (!function_exists('category_images')) {
	/** Satu gambar produk per kategori (untuk lingkaran kategori): array(category_id => file gambar). */
	function category_images()
	{
		static $map = NULL;
		if ($map === NULL) {
			$CI =& get_instance();
			$map = array();
			$rows = $CI->db->query('SELECT category_id, MIN(image) AS image FROM products WHERE is_active = 1 AND image IS NOT NULL GROUP BY category_id')->result();
			foreach ($rows as $r) {
				$map[(int) $r->category_id] = $r->image;
			}
		}
		return $map;
	}
}

if (!function_exists('mb_substr_safe')) {
	/** Potong teks ke N karakter (UTF-8) tanpa bergantung pada ekstensi mbstring. */
	function mb_substr_safe($s, $len)
	{
		return function_exists('mb_substr') ? mb_substr($s, 0, $len, 'UTF-8') : substr($s, 0, $len);
	}
}
