<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('kasir.access');
		$this->load->model(array('product_model', 'category_model', 'order_model'));
	}

	public function index()
	{
		$filters = array(
			'active_only' => 1,
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'category_id' => (int) $this->input->get('kategori'),
		);

		$products = $this->product_model->get_all($filters, 100, 0, 'p.id ASC');
		$product_ids = array();
		foreach ($products as $product) {
			$product_ids[] = $product->id;
		}

		$data = array(
			'title'       => 'Terminal Kasir - '.site('name'),
			'products'    => $products,
			'categories'  => $this->category_model->all_with_count(),
			'filters'     => $filters,
			'cart'        => $this->shopping_cart->detail(),
			'sizes'       => size_list(),
			'size_stocks' => $this->product_model->sizes_for_many($product_ids),
			'pos_success' => $this->session->flashdata('pos_success'),
			'pos_invoice' => $this->session->flashdata('pos_invoice'),
			'pos_error'   => $this->session->flashdata('pos_error'),
		);

		$this->load->view('pos/index', $data);
	}

	public function tambah()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('pos');
			return;
		}

		$id   = (int) $this->input->post('product_id');
		$size = strtoupper(trim((string) $this->input->post('size')));
		$qty  = (int) $this->input->post('qty');

		if ($id < 1 || !in_array($size, size_list(), TRUE) || $qty < 1) {
			$this->session->set_flashdata('pos_error', 'Produk, ukuran, atau jumlah tidak valid.');
			$this->back();
			return;
		}

		$product = $this->product_model->find($id);
		if (!$product || !$product->is_active) {
			$this->session->set_flashdata('pos_error', 'Produk tidak ditemukan.');
			$this->back();
			return;
		}

		$stock   = $this->product_model->size_stock($id, $size);
		$in_cart = $this->shopping_cart->qty_of($id, $size);

		if ($stock < 1 || $in_cart + $qty > $stock) {
			$this->session->set_flashdata(
				'pos_error',
				'Stok '.$product->name.' kemasan '.strtolower($size).' tersisa '.$stock.'.'
			);
			$this->back();
			return;
		}

		$this->shopping_cart->add($id, $size, $qty);
		$this->session->set_flashdata(
			'pos_success',
			$product->name.' ('.$size.') x'.$qty.' ditambahkan ke keranjang.'
		);
		$this->back();
	}

	public function ubah()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('pos');
			return;
		}

		$key = trim((string) $this->input->post('key'));
		$qty = (int) $this->input->post('qty');
		$parsed = $this->shopping_cart->parse_key($key);

		if (!$parsed) {
			$this->session->set_flashdata('pos_error', 'Data keranjang tidak valid.');
			$this->back();
			return;
		}

		if ($qty < 0) {
			$qty = 0;
		}

		if ($qty > 0) {
			$stock = $this->product_model->size_stock($parsed[0], $parsed[1]);
			if ($qty > $stock) {
				$this->session->set_flashdata(
					'pos_error',
					'Stok kemasan '.strtolower($parsed[1]).' hanya tersisa '.$stock.'.'
				);
				$this->back();
				return;
			}
		}

		$this->shopping_cart->set($key, $qty);
		$this->back();
	}

	public function hapus()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('pos');
			return;
		}

		$this->shopping_cart->remove(trim((string) $this->input->post('key')));
		$this->back();
	}

	public function kosongkan()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('pos');
			return;
		}

		$this->shopping_cart->clear();
		$this->session->set_flashdata('pos_success', 'Keranjang dikosongkan.');
		$this->back();
	}

	public function checkout()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST') {
			redirect('pos');
			return;
		}

		$this->form_validation->set_rules('customer_name', 'Nama pelanggan', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('phone', 'No. HP', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('order_type', 'Jenis pesanan', 'trim|required|in_list[instore,pickup,delivery]');
		$this->form_validation->set_rules('payment_method', 'Metode pembayaran', 'trim|required|in_list[kasir,qris]');
		$this->form_validation->set_rules('address', 'Alamat', 'trim|max_length[255]');
		$this->form_validation->set_rules('notes', 'Catatan', 'trim|max_length[500]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('pos_error', strip_tags(validation_errors(' ', ' ')));
			$this->back();
			return;
		}

		$order_type = trim((string) $this->input->post('order_type', TRUE));
		$address    = trim((string) $this->input->post('address', TRUE));

		if ($order_type === 'delivery' && $address === '') {
			$this->session->set_flashdata('pos_error', 'Alamat wajib diisi untuk pesanan delivery.');
			$this->back();
			return;
		}

		$cart = $this->shopping_cart->detail();
		if (empty($cart['items'])) {
			$this->session->set_flashdata('pos_error', 'Keranjang masih kosong.');
			$this->back();
			return;
		}

		$items = array();
		foreach ($cart['items'] as $line) {
			$items[] = array(
				'id'   => (int) $line->product->id,
				'size' => $line->size,
				'qty'  => (int) $line->qty,
			);
		}

		$customer = array(
			'user_id'        => 0,
			'customer_name'  => trim((string) $this->input->post('customer_name', TRUE)),
			'phone'          => trim((string) $this->input->post('phone', TRUE)),
			'order_type'     => $order_type,
			'address'        => $address,
			'notes'          => trim((string) $this->input->post('notes', TRUE)),
			'payment_method' => trim((string) $this->input->post('payment_method', TRUE)),
		);

		$result = $this->order_model->create($customer, $items);

		if (!is_array($result) || count($result) < 2 || !$result[0]) {
			$message = is_array($result) && isset($result[1])
				? (string) $result[1]
				: 'Pesanan gagal dibuat.';
			$this->session->set_flashdata('pos_error', $message);
			$this->back();
			return;
		}

		$this->shopping_cart->clear();
		$this->session->set_flashdata('pos_success', 'Pesanan '.$result[1].' berhasil dibuat.');
		$this->session->set_flashdata('pos_invoice', $result[1]);
		redirect('pos');
	}

	public function cetak_struk($invoice_no = '')
	{
		$code = trim(rawurldecode((string) $invoice_no));
		$order = $code !== '' ? $this->order_model->find_by_code($code) : NULL;

		if (!$order) {
			show_404();
			return;
		}

		$data = array(
			'title'      => 'Struk '.$order->code,
			'order'      => $order,
			'items'      => $this->order_model->items((int) $order->id),
			'paper'      => strtolower((string) $this->input->get('paper')) === '80' ? 80 : 58,
			'printed_at' => date('Y-m-d H:i:s'),
		);

		$this->load->view('pos/cetak_struk', $data);
	}

	protected function back()
	{
		$params = array();
		$q = trim((string) $this->input->post('q', TRUE));
		if ($q !== '') {
			$params['q'] = $q;
		}
		$category = (int) $this->input->post('kategori');
		if ($category > 0) {
			$params['kategori'] = $category;
		}
		redirect('pos'.($params ? '?'.http_build_query($params) : ''));
	}
}
