<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pembuat struk PDF (lebar 80 mm, tinggi menyesuaikan isi) tanpa library tambahan.
 * Memakai font bawaan PDF (Helvetica) sehingga berjalan di XAMPP tanpa composer.
 * Semua angka diambil dari data pesanan di database.
 */
class Receipt_pdf
{
	const PAGE_W = 226.77; // 80 mm dalam poin

	protected $ops = array();
	protected $y = 0;
	protected $image = NULL;

	// Lebar karakter Helvetica (ASCII 32-126) per 1000 unit.
	protected $w_reg = array(
		278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,
		556,556,556,556,556,556,556,556,556,556,
		278,278,584,584,584,556,1015,
		667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,667,778,722,667,611,722,667,944,667,667,611,
		278,278,278,469,556,333,
		556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,556,556,333,500,278,556,500,722,500,500,500,
		334,260,334,584
	);
	protected $w_bold = array(
		278,333,474,556,556,889,722,238,333,333,389,584,278,333,278,278,
		556,556,556,556,556,556,556,556,556,556,
		333,333,584,584,584,611,975,
		722,722,722,722,667,611,778,722,278,556,722,611,833,722,778,667,778,722,667,611,722,667,944,667,667,611,
		333,278,333,584,556,333,
		556,611,556,611,556,333,611,611,278,278,556,278,889,611,611,611,611,389,556,333,611,556,778,556,556,500,
		389,280,389,584
	);

	protected $c_orange = array(0.91, 0.40, 0.06);
	protected $c_ink    = array(0.23, 0.14, 0.08);
	protected $c_muted  = array(0.50, 0.42, 0.35);
	protected $c_green  = array(0.25, 0.48, 0.24);
	protected $c_cream  = array(0.99, 0.95, 0.88);
	protected $c_white  = array(1, 1, 1);

	/**
	 * @param object $order  baris tabel orders
	 * @param array  $items  baris tabel order_items
	 * @param array  $store  name, address, phone, hours
	 * @return string isi file PDF
	 */
	public function render($order, $items, $store)
	{
		$this->ops = array();
		$this->image = NULL;
		$W = self::PAGE_W;
		$m = 14;
		$cw = $W - 2 * $m;

		// Header: banner Nana Crunch (logo + nama)
		$banner = FCPATH.'assets/img/banner-nana-crunch.jpg';
		$this->y = 0;
		if (is_file($banner) && ($info = @getimagesize($banner)) && $info[2] === IMAGETYPE_JPEG) {
			$h = $W * $info[1] / $info[0];
			$this->image = array('file' => $banner, 'w' => $info[0], 'h' => $info[1], 'ch' => isset($info['channels']) ? (int) $info['channels'] : 3);
			$this->ops[] = array('img', 0, 0, $W, $h);
			$this->y = $h + 16;
		} else {
			$this->y = 16;
		}

		$this->center($store['name'], 17, TRUE, $this->c_orange, $W);
		$this->y += 4;
		$this->center('Keripik Pisang - Renyah, Gurih, Bikin Nagih', 7.5, FALSE, $this->c_muted, $W);
		if (!empty($store['address'])) {
			foreach ($this->wrap($store['address'], 7.5, FALSE, $cw) as $ln) {
				$this->center($ln, 7.5, FALSE, $this->c_muted, $W);
			}
		}
		$contact = trim($store['phone'].(empty($store['hours']) ? '' : '  |  '.$store['hours']), ' |');
		if ($contact !== '') {
			foreach ($this->wrap($contact, 7.5, FALSE, $cw) as $ln) {
				$this->center($ln, 7.5, FALSE, $this->c_muted, $W);
			}
		}
		$this->y += 8;
		$this->dash($m, $W - $m);

		// Judul + nomor invoice
		$this->y += 12;
		$this->center('STRUK PEMESANAN', 8.5, TRUE, $this->c_muted, $W);
		$this->y += 4;
		$this->rrect($m, $this->y, $cw, 26, 6, $this->c_cream);
		$this->text($W / 2, $this->y + 17.5, $order->code, 12, TRUE, $this->c_ink, 'center');
		$this->y += 26 + 4;

		// Info transaksi
		$ts = strtotime($order->created_at);
		$this->kv('Tanggal', date('d/m/Y H:i', $ts).' WIB', $m, $cw);
		$this->kv('Pelanggan', $order->customer_name, $m, $cw);
		$this->kv('WhatsApp', $order->phone, $m, $cw);
		$this->kv('Tipe pesanan', function_exists('order_type_label') ? order_type_label($order->order_type) : $order->order_type, $m, $cw);
		$this->y += 4;
		$this->dash($m, $W - $m);

		// Daftar produk
		$this->y += 12;
		$this->text($m, $this->y, 'PRODUK', 7.5, TRUE, $this->c_muted);
		$this->text($W - $m, $this->y, 'JUMLAH', 7.5, TRUE, $this->c_muted, 'right');
		$this->y += 6;
		foreach ($items as $it) {
			$label = function_exists('item_label') ? item_label($it) : $it->product_name;
			$this->y += 8;
			foreach ($this->wrap($label, 8.5, TRUE, $cw) as $ln) {
				$this->y += 9;
				$this->text($m, $this->y, $ln, 8.5, TRUE, $this->c_ink);
			}
			$this->y += 10;
			$this->text($m, $this->y, (int) $it->qty.' x '.$this->rp($it->price), 8, FALSE, $this->c_muted);
			$this->text($W - $m, $this->y, $this->rp($it->subtotal), 8.5, TRUE, $this->c_ink, 'right');
		}
		$this->y += 10;
		$this->dash($m, $W - $m);

		// Rincian biaya
		$this->y += 4;
		$this->kv('Subtotal', $this->rp($order->items_total), $m, $cw);
		if ((float) $order->base_fee > 0) {
			$this->kv('Biaya layanan', $this->rp($order->base_fee), $m, $cw);
		}
		if ((float) $order->delivery_fee > 0) {
			$this->kv('Ongkos kirim', $this->rp($order->delivery_fee), $m, $cw);
		}
		if ((float) $order->discount > 0) {
			$this->kv('Diskon', '- '.$this->rp($order->discount), $m, $cw);
		}
		$this->y += 8;
		$this->rrect($m, $this->y, $cw, 30, 7, $this->c_orange);
		$this->y += 19;
		$this->text($m + 10, $this->y, 'TOTAL', 10, TRUE, $this->c_white);
		$this->text($W - $m - 10, $this->y, $this->rp($order->total), 12, TRUE, $this->c_white, 'right');
		$this->y += 20;

		// Pembayaran & status
		$this->kv('Metode pembayaran', $this->payment_label($order->payment_method), $m, $cw);
		$pay = $this->payment_status($order);
		$this->badge('Status pembayaran', $pay[0], $pay[1], $m, $cw);
		$st_map = array(
			'pending' => 'PESANAN DITERIMA', 'menunggu_konfirmasi' => 'PESANAN DITERIMA',
			'diproses' => 'DIPROSES', 'siap_diambil' => 'SIAP DIAMBIL', 'selesai' => 'SELESAI',
		);
		$st = (string) $order->status;
		$st_label = isset($st_map[$st]) ? $st_map[$st] : strtoupper(str_replace('_', ' ', $st));
		$this->badge('Status pesanan', $st_label, $st === 'selesai' ? $this->c_green : $this->c_orange, $m, $cw);
		$this->y += 6;
		$this->dash($m, $W - $m);

		// Penutup
		$this->y += 16;
		$this->center('Terima kasih sudah berbelanja', 9.5, TRUE, $this->c_ink, $W);
		$this->y += 12;
		$this->center('di Nana Crunch!', 9.5, TRUE, $this->c_orange, $W);
		$this->y += 13;
		$this->center('Renyah, gurih, bikin nagih!', 8, FALSE, $this->c_muted, $W);
		$this->y += 16;
		$this->center('Struk ini sah sebagai bukti pemesanan.', 6.5, FALSE, $this->c_muted, $W);
		$this->y += 9;
		$this->center('Dibuat otomatis oleh sistem pada '.date('d/m/Y H:i').' WIB', 6.5, FALSE, $this->c_muted, $W);
		$this->y += 18;

		return $this->build($W, $this->y);
	}

	/* ---------- data ---------- */

	protected function rp($n)
	{
		return 'Rp '.number_format((float) $n, 0, ',', '.');
	}

	protected function payment_label($m)
	{
		$map = array('kasir' => 'Bayar di Kasir (Tunai)', 'tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer Bank', 'cod' => 'Bayar di Tempat');
		$k = strtolower((string) $m);
		return isset($map[$k]) ? $map[$k] : ucfirst($k);
	}

	/** Status pembayaran berdasarkan data pesanan (tidak ada tabel pembayaran terpisah). */
	protected function payment_status($order)
	{
		$m = strtolower((string) $order->payment_method);
		if ($order->status === 'selesai') {
			return array('LUNAS', $this->c_green);
		}
		if (in_array($m, array('kasir', 'tunai', 'cod'), TRUE)) {
			return array('BAYAR DI KASIR', $this->c_orange);
		}
		return array('LUNAS', $this->c_green);
	}

	/* ---------- primitif tata letak (y dihitung dari atas halaman) ---------- */

	protected function widths($bold)
	{
		return $bold ? $this->w_bold : $this->w_reg;
	}

	protected function cp($s)
	{
		$s = (string) $s;
		$out = @iconv('UTF-8', 'CP1252//TRANSLIT//IGNORE', $s);
		if ($out === FALSE || $out === NULL) {
			$out = preg_replace('/[^\x20-\x7E]/', '?', $s);
		}
		return $out;
	}

	protected function strw($s, $size, $bold)
	{
		$w = $this->widths($bold);
		$t = 0;
		$len = strlen($s);
		for ($i = 0; $i < $len; $i++) {
			$c = ord($s[$i]);
			$t += ($c >= 32 && $c <= 126) ? $w[$c - 32] : 556;
		}
		return $t * $size / 1000;
	}

	protected function wrap($s, $size, $bold, $maxw)
	{
		$s = $this->cp($s);
		$lines = array();
		$cur = '';
		foreach (preg_split('/\s+/', trim($s)) as $word) {
			$try = $cur === '' ? $word : $cur.' '.$word;
			if ($this->strw($try, $size, $bold) <= $maxw || $cur === '') {
				$cur = $try;
			} else {
				$lines[] = $cur;
				$cur = $word;
			}
		}
		if ($cur !== '') {
			$lines[] = $cur;
		}
		return $lines ? $lines : array('');
	}

	protected function text($x, $y, $s, $size, $bold, $color, $align = 'left')
	{
		$s = $this->cp($s);
		$w = $this->strw($s, $size, $bold);
		if ($align === 'right') {
			$x -= $w;
		} elseif ($align === 'center') {
			$x -= $w / 2;
		}
		$this->ops[] = array('txt', $x, $y, $s, $size, $bold, $color);
	}

	protected function center($s, $size, $bold, $color, $W)
	{
		$this->y += $size + 3;
		$this->text($W / 2, $this->y, $s, $size, $bold, $color, 'center');
	}

	/** Baris label (kiri) dan nilai (kanan); nilai panjang dipotong ke beberapa baris. */
	protected function kv($label, $value, $m, $cw)
	{
		$labw = $this->strw($this->cp($label), 8, FALSE) + 8;
		$lines = $this->wrap($value, 8.5, TRUE, $cw - $labw);
		$this->y += 12;
		$this->text($m, $this->y, $label, 8, FALSE, $this->c_muted);
		foreach ($lines as $i => $ln) {
			if ($i > 0) {
				$this->y += 10;
			}
			$this->text($m + $cw, $this->y, $ln, 8.5, TRUE, $this->c_ink, 'right');
		}
	}

	protected function badge($label, $value, $color, $m, $cw)
	{
		$this->y += 17;
		$this->text($m, $this->y, $label, 8, FALSE, $this->c_muted);
		$bw = $this->strw($this->cp($value), 7.5, TRUE) + 14;
		$this->rrect($m + $cw - $bw, $this->y - 11, $bw, 15, 7.5, $color);
		$this->text($m + $cw - $bw / 2, $this->y, $value, 7.5, TRUE, $this->c_white, 'center');
	}

	protected function dash($x1, $x2)
	{
		$this->ops[] = array('dash', $x1, $this->y, $x2);
	}

	protected function rrect($x, $ytop, $w, $h, $r, $color)
	{
		$this->ops[] = array('rrect', $x, $ytop, $w, $h, $r, $color);
	}

	/* ---------- penulisan file PDF ---------- */

	protected function num($n)
	{
		return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
	}

	protected function esc($s)
	{
		return str_replace(array('\\', '(', ')', "\r", "\n"), array('\\\\', '\\(', '\\)', '', ' '), $s);
	}

	protected function build($W, $H)
	{
		$H = max($H, 200);
		$c = '';
		foreach ($this->ops as $op) {
			switch ($op[0]) {
				case 'txt':
					list(, $x, $y, $s, $size, $bold, $col) = $op;
					$c .= sprintf("BT /%s %s Tf %s %s %s rg %s %s Td (%s) Tj ET\n", $bold ? 'F2' : 'F1', $this->num($size),
						$this->num($col[0]), $this->num($col[1]), $this->num($col[2]), $this->num($x), $this->num($H - $y), $this->esc($s));
					break;
				case 'dash':
					list(, $x1, $y, $x2) = $op;
					$c .= sprintf("q 0.75 w [3 2.5] 0 d 0.78 0.70 0.58 RG %s %s m %s %s l S Q\n", $this->num($x1), $this->num($H - $y), $this->num($x2), $this->num($H - $y));
					break;
				case 'rrect':
					list(, $x, $yt, $w, $h, $r, $col) = $op;
					$y = $H - $yt - $h;
					$k = $r * 0.5523;
					$c .= sprintf("q %s %s %s rg %s %s m %s %s l %s %s %s %s %s %s c %s %s l %s %s %s %s %s %s c %s %s l %s %s %s %s %s %s c %s %s l %s %s %s %s %s %s c f Q\n",
						$this->num($col[0]), $this->num($col[1]), $this->num($col[2]),
						$this->num($x + $r), $this->num($y),
						$this->num($x + $w - $r), $this->num($y),
						$this->num($x + $w - $r + $k), $this->num($y), $this->num($x + $w), $this->num($y + $r - $k), $this->num($x + $w), $this->num($y + $r),
						$this->num($x + $w), $this->num($y + $h - $r),
						$this->num($x + $w), $this->num($y + $h - $r + $k), $this->num($x + $w - $r + $k), $this->num($y + $h), $this->num($x + $w - $r), $this->num($y + $h),
						$this->num($x + $r), $this->num($y + $h),
						$this->num($x + $r - $k), $this->num($y + $h), $this->num($x), $this->num($y + $h - $r + $k), $this->num($x), $this->num($y + $h - $r),
						$this->num($x), $this->num($y + $r),
						$this->num($x), $this->num($y + $r - $k), $this->num($x + $r - $k), $this->num($y), $this->num($x + $r), $this->num($y));
					break;
				case 'img':
					list(, $x, $yt, $w, $h) = $op;
					$c .= sprintf("q %s 0 0 %s %s %s cm /Im1 Do Q\n", $this->num($w), $this->num($h), $this->num($x), $this->num($H - $yt - $h));
					break;
			}
		}

		$objs = array();
		$objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
		$objs[2] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
		$res = '/Font << /F1 5 0 R /F2 6 0 R >>'.($this->image ? ' /XObject << /Im1 7 0 R >>' : '');
		$objs[3] = sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %s %s] /Resources << %s >> /Contents 4 0 R >>', $this->num($W), $this->num($H), $res);
		$objs[4] = '<< /Length '.strlen($c)." >>\nstream\n".$c."endstream";
		$objs[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
		$objs[6] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
		if ($this->image) {
			$data = file_get_contents($this->image['file']);
			$cs = $this->image['ch'] === 1 ? '/DeviceGray' : '/DeviceRGB';
			$objs[7] = sprintf('<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace %s /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>', $this->image['w'], $this->image['h'], $cs, strlen($data))."\nstream\n".$data."\nendstream";
		}
		$objs[8] = '<< /Title (Struk Pemesanan Nana Crunch) /Producer (Nana Crunch) >>';

		$pdf = "%PDF-1.4\n";
		$offsets = array();
		foreach ($objs as $n => $body) {
			$offsets[$n] = strlen($pdf);
			$pdf .= $n." 0 obj\n".$body."\nendobj\n";
		}
		$xref = strlen($pdf);
		$count = max(array_keys($objs)) + 1;
		$pdf .= "xref\n0 ".$count."\n0000000000 65535 f \n";
		for ($i = 1; $i < $count; $i++) {
			$pdf .= isset($offsets[$i]) ? sprintf("%010d 00000 n \n", $offsets[$i]) : "0000000000 65535 f \n";
		}
		$pdf .= "trailer\n<< /Size ".$count." /Root 1 0 R /Info 8 0 R >>\nstartxref\n".$xref."\n%%EOF";
		return $pdf;
	}
}
