<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Keranjang belanja sederhana berbasis session.
 * Menyimpan array: "idproduk_UKURAN" => qty   (mis. "12_XL" => 2)
 * Produk yang sama dengan ukuran berbeda menjadi baris terpisah.
 */
class Shopping_cart {

	protected $CI;
	protected $key = 'cart';

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	/** Buat kunci keranjang dari id produk dan ukuran. */
	public function make_key($id, $size)
	{
		return (int) $id.'_'.strtoupper(trim((string) $size));
	}

	/** Pecah kunci keranjang. Return array(id, size) atau NULL bila tidak valid. */
	public function parse_key($key)
	{
		if (!preg_match('/^(\d+)_([0-9A-Z]+)$/', (string) $key, $m)) {
			return NULL;
		}
		if (!in_array($m[2], size_list(), TRUE)) {
			return NULL;
		}
		return array((int) $m[1], $m[2]);
	}

	public function items()
	{
		$cart = $this->CI->session->userdata($this->key);
		if (!is_array($cart)) {
			return array();
		}
		// Buang isi keranjang format lama (tanpa ukuran).
		foreach (array_keys($cart) as $k) {
			if ($this->parse_key($k) === NULL) {
				unset($cart[$k]);
			}
		}
		return $cart;
	}

	public function qty_of($id, $size)
	{
		$cart = $this->items();
		$k = $this->make_key($id, $size);
		return isset($cart[$k]) ? (int) $cart[$k] : 0;
	}

	public function add($id, $size, $qty = 1)
	{
		$cart = $this->items();
		$k = $this->make_key($id, $size);
		if ($this->parse_key($k) === NULL) {
			return;
		}
		$cart[$k] = (isset($cart[$k]) ? $cart[$k] : 0) + max(1, (int) $qty);
		$this->CI->session->set_userdata($this->key, $cart);
	}

	public function set($key, $qty)
	{
		if ($this->parse_key($key) === NULL) {
			return;
		}
		$cart = $this->items();
		if ((int) $qty <= 0) {
			unset($cart[$key]);
		} else {
			$cart[$key] = (int) $qty;
		}
		$this->CI->session->set_userdata($this->key, $cart);
	}

	public function remove($key)
	{
		$this->set($key, 0);
	}

	public function clear()
	{
		$this->CI->session->unset_userdata($this->key);
	}

	public function count()
	{
		return array_sum($this->items());
	}

	/**
	 * Detail keranjang dengan data produk dan stok ukuran terbaru dari database.
	 * Mengembalikan array('items' => [...], 'total' => int)
	 * Tiap item: product, size, key, qty, size_stock, subtotal
	 */
	public function detail()
	{
		$cart = $this->items();
		$result = array('items' => array(), 'total' => 0);
		if (empty($cart)) {
			return $result;
		}

		$ids = array();
		foreach (array_keys($cart) as $k) {
			$parsed = $this->parse_key($k);
			$ids[] = $parsed[0];
		}
		$products = $this->CI->product_model->get_many($ids);
		$sizes    = $this->CI->product_model->sizes_for_many($ids);

		$changed = FALSE;
		foreach ($cart as $k => $qty) {
			$parsed = $this->parse_key($k);
			$id   = $parsed[0];
			$size = $parsed[1];
			$size_stock = isset($sizes[$id][$size]) ? (int) $sizes[$id][$size] : 0;

			if (!isset($products[$id]) || !$products[$id]->is_active || $size_stock < 1) {
				unset($cart[$k]); // produk / ukuran sudah tidak tersedia
				$changed = TRUE;
				continue;
			}
			$p = $products[$id];
			if ($qty > $size_stock) { // sesuaikan dengan stok terbaru
				$qty = $size_stock;
				$cart[$k] = $qty;
				$changed = TRUE;
			}
			$subtotal = $p->price * $qty;
			$result['items'][] = (object) array(
				'product'    => $p,
				'size'       => $size,
				'key'        => $k,
				'qty'        => $qty,
				'size_stock' => $size_stock,
				'subtotal'   => $subtotal,
			);
			$result['total'] += $subtotal;
		}
		if ($changed) {
			$this->CI->session->set_userdata($this->key, $cart);
		}
		return $result;
	}
}
