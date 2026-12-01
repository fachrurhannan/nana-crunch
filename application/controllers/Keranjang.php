<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->deny_staff_ordering();
	}

	public function index()
	{
		$cart = $this->shopping_cart->detail();
		$data['title'] = 'Keranjang Belanja - '.site('name');
		$data['cart']  = $cart;
		$data['discount'] = $this->order_model->first_order_discount((int) $this->session->userdata('user_id'), $cart['total']);
		$this->render('keranjang/index', $data);
	}

	public function tambah($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('produk');
		}
		$product = $this->product_model->find($id);
		if (!$product || !$product->is_active || $product->stock < 1) {
			$this->session->set_flashdata('error', 'Produk tidak tersedia.');
			redirect('produk');
		}

		$size = strtoupper(trim((string) $this->input->post('size', TRUE)));
		if (!in_array($size, size_list(), TRUE)) {
			$this->session->set_flashdata('error', 'Pilih kemasan terlebih dahulu.');
			redirect('produk/detail/'.$product->id);
		}

		$size_stock = $this->product_model->size_stock($product->id, $size);
		if ($size_stock < 1) {
			$this->session->set_flashdata('error', 'Kemasan '.strtolower($size).' sedang habis.');
			redirect('produk/detail/'.$product->id);
		}

		$qty = max(1, (int) $this->input->post('qty'));
		$already = $this->shopping_cart->qty_of($product->id, $size);
		$qty = min($qty, $size_stock - $already);

		if ($qty < 1) {
			$this->session->set_flashdata('error', 'Jumlah kemasan '.strtolower($size).' di keranjang sudah mencapai stok yang tersedia.');
		} else {
			$this->shopping_cart->add($product->id, $size, $qty);
			$this->session->set_flashdata('success', '"'.$product->name.'" kemasan '.strtolower($size).' ditambahkan ke keranjang.');
		}

		$back = $this->input->server('HTTP_REFERER');
		if ($back && strpos($back, base_url()) === 0 && strpos($back, '/keranjang') === FALSE) {
			redirect($back);
		}
		redirect('keranjang');
	}

	public function ubah()
	{
		if ($this->input->method() === 'post') {
			$qtys = (array) $this->input->post('qty');
			$parsed = array();
			$ids = array();
			foreach ($qtys as $key => $qty) {
				$p = $this->shopping_cart->parse_key($key);
				if ($p !== NULL) {
					$parsed[$key] = $p;
					$ids[] = $p[0];
				}
			}
			$sizes = $this->product_model->sizes_for_many($ids);
			foreach ($parsed as $key => $p) {
				$stock = isset($sizes[$p[0]][$p[1]]) ? (int) $sizes[$p[0]][$p[1]] : 0;
				$this->shopping_cart->set($key, min((int) $qtys[$key], $stock));
			}
			$this->session->set_flashdata('success', 'Keranjang diperbarui.');
		}
		redirect('keranjang');
	}

	public function hapus($key = '')
	{
		if ($this->input->method() === 'post') {
			$this->shopping_cart->remove(rawurldecode((string) $key));
			$this->session->set_flashdata('success', 'Produk dihapus dari keranjang.');
		}
		redirect('keranjang');
	}

	public function kosongkan()
	{
		if ($this->input->method() === 'post') {
			$this->shopping_cart->clear();
		}
		redirect('keranjang');
	}
}
