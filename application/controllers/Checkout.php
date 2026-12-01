<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		// Halaman konfirmasi (sukses) tetap bisa dibuka; membuat pesanan hanya untuk pelanggan.
		if ($this->router->fetch_method() !== 'sukses') {
			$this->deny_staff_ordering();
		}
	}

	public function index()
	{
		$cart = $this->shopping_cart->detail();

		if (empty($cart['items'])) {
			$this->session->set_flashdata(
				'error',
				'Keranjang belanja masih kosong.'
			);

			redirect('keranjang');
			return;
		}

		$data['title'] = 'Checkout - '.site('name');
		$data['cart']  = $cart;

		$user_id = (int) $this->session->userdata('user_id');

		$data['discount'] = $this->order_model->first_order_discount(
			$user_id,
			(int) $cart['total']
		);

		$this->render('checkout/index', $data);
	}

	public function proses()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('checkout');
			return;
		}

		$cart = $this->shopping_cart->detail();

		if (empty($cart['items'])) {
			$this->session->set_flashdata(
				'error',
				'Keranjang belanja masih kosong.'
			);

			redirect('keranjang');
			return;
		}

		/*
		 * Validasi data pelanggan.
		 */
		$this->form_validation->set_rules(
			'customer_name',
			'Nama',
			'trim|required'
		);

		$this->form_validation->set_rules(
			'phone',
			'No. WhatsApp',
			'trim|required'
		);

		$this->form_validation->set_rules(
			'order_type',
			'Tipe Pesanan',
			'trim|required|in_list[instore,pickup,delivery]'
		);

		$this->form_validation->set_rules(
			'address',
			'Alamat',
			'trim'
		);

		$this->form_validation->set_rules(
			'notes',
			'Catatan',
			'trim'
		);

		/*
		 * Metode pembayaran yang diizinkan.
		 */
		$this->form_validation->set_rules(
			'payment_method',
			'Metode Pembayaran',
			'trim|required|in_list[kasir,qris]'
		);

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata(
				'error',
				strip_tags(validation_errors())
			);

			redirect('checkout');
			return;
		}

		/*
		 * Jenis pesanan.
		 */
		$order_type = trim(
			(string) $this->input->post('order_type', TRUE)
		);


		/*
		 * Validasi alamat untuk delivery.
		 */
		$address = trim(
			(string) $this->input->post('address', TRUE)
		);

		if ($order_type === 'delivery' && $address === '') {
			$this->session->set_flashdata(
				'error',
				'Alamat wajib diisi untuk pesanan delivery.'
			);

			redirect('checkout');
			return;
		}

		/*
		 * Siapkan item pesanan.
		 */
		$items = array();

		foreach ($cart['items'] as $item) {
			if (
				!isset($item->product) ||
				!$item->product ||
				!isset($item->product->id) ||
				!isset($item->qty)
			) {
				continue;
			}

			$product_id = (int) $item->product->id;
			$qty = (int) $item->qty;

			if ($product_id <= 0 || $qty <= 0) {
				continue;
			}

			$size = isset($item->size) ? (string) $item->size : '';

			if (!in_array($size, size_list(), TRUE)) {
				continue;
			}

			$items[] = array(
				'id'   => $product_id,
				'size' => $size,
				'qty'  => $qty
			);
		}

		if (empty($items)) {
			$this->session->set_flashdata(
				'error',
				'Produk di keranjang tidak valid.'
			);

			redirect('keranjang');
			return;
		}

		/*
		 * Siapkan data pelanggan dan pesanan.
		 */
		$user_id = (int) $this->session->userdata('user_id');

		$customer = array(
			'user_id'        => $user_id,
			'customer_name'  => trim(
				(string) $this->input->post('customer_name', TRUE)
			),
			'phone'          => trim(
				(string) $this->input->post('phone', TRUE)
			),
			'order_type'     => $order_type,
			'address'        => $address,
			'notes'          => trim(
				(string) $this->input->post('notes', TRUE)
			),
			'payment_method' => trim(
				(string) $this->input->post('payment_method', TRUE)
			)
		);

		/*
		 * Buat pesanan melalui Order_model.
		 *
		 * Format hasil yang diharapkan:
		 * [TRUE, 'INV-xxxxxx']
		 * [FALSE, 'Pesan error']
		 */
		$result = $this->order_model->create(
			$customer,
			$items
		);

		if (!is_array($result) || count($result) < 2) {
			$this->session->set_flashdata(
				'error',
				'Terjadi kesalahan saat membuat pesanan.'
			);

			redirect('checkout');
			return;
		}

		$success = (bool) $result[0];

		$message = isset($result[1])
			? trim((string) $result[1])
			: '';

		if (!$success) {
			$this->session->set_flashdata(
				'error',
				$message !== ''
					? $message
					: 'Pesanan gagal dibuat.'
			);

			redirect('checkout');
			return;
		}

		/*
		 * Pastikan kode pesanan tersedia.
		 */
		if ($message === '') {
			$this->session->set_flashdata(
				'error',
				'Pesanan berhasil disimpan, tetapi kode pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		$code = $message;

		/*
		 * Simpan kode pesanan ke session.
		 */
		$this->session->set_userdata(
			'last_order',
			$code
		);

		/*
		 * Kosongkan keranjang setelah order berhasil.
		 */
		$this->shopping_cart->clear();

		/*
		 * Kirim struk (PDF) otomatis ke WhatsApp pelanggan. Hanya terkirim sekali
		 * per pesanan; kegagalan WhatsApp tidak membatalkan pesanan.
		 */
		$new_order = $this->order_model->find_by_code($code);
		if ($new_order) {
			try {
				$this->load->library('receipt_service');
				$this->receipt_service->send((int) $new_order->id, FALSE);
			} catch (Exception $e) {
				log_message('error', 'Struk WA checkout: ' . $e->getMessage());
			} catch (Error $e) {
				log_message('error', 'Struk WA checkout: ' . $e->getMessage());
			}
		}

		/*
		 * Arahkan ke halaman sukses.
		 */
		redirect(
			site_url('checkout/sukses/' . rawurlencode($code))
		);

		return;
	}

	/*
	 * Alias untuk kompatibilitas dengan form lama.
	 */
	public function buat_pesanan()
	{
		$this->proses();
		return;
	}

	public function sukses($code = '')
	{
		$code = trim(rawurldecode((string) $code));

		/*
		 * Ambil kode dari session jika URL kosong.
		 */
		if ($code === '') {
			$session_code = $this->session->userdata(
				'last_order'
			);

			if (is_string($session_code)) {
				$code = trim($session_code);
			}
		}

		if ($code === '') {
			$this->session->set_flashdata(
				'error',
				'Kode pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		/*
		 * Cari pesanan berdasarkan kode.
		 */
		$order = $this->order_model->find_by_code($code);

		if (!$order) {
			$this->session->set_flashdata(
				'error',
				'Pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		/*
		 * Halaman ini memuat nama, HP, dan alamat: hanya boleh dibuka oleh
		 * pembuat pesanan (sesi yang sama), pemilik akun, atau staf.
		 */
		$is_owner = $this->session->userdata('last_order') === $order->code
			|| (!empty($order->user_id) && (int) $order->user_id === (int) $this->session->userdata('user_id'))
			|| (bool) $this->session->userdata('staff_id');
		if (!$is_owner) {
			$this->session->set_flashdata('error', 'Gunakan kode pesanan dan nomor HP untuk melihat pesanan Anda.');
			redirect('cek-pesanan');
			return;
		}

		/*
		 * Ambil detail item pesanan.
		 */
		$order_items = $this->order_model->items(
			(int) $order->id
		);

		$data['title'] = 'Pesanan Berhasil - '.site('name');
		$data['order'] = $order;
		$data['items'] = $order_items;

		$this->load->model('receipt_model');
		$data['wa_receipt'] = $this->receipt_model->get((int) $order->id);

		$this->render(
			'checkout/sukses',
			$data
		);

		return;
	}


	protected function _cb_address($value)
	{
		if (
			trim(
				(string) $this->input->post('order_type', TRUE)
			) === 'delivery'
		) {
			if (trim((string) $value) === '') {
				$this->form_validation->set_message(
					'_cb_address',
					'Alamat wajib diisi untuk pesanan delivery.'
				);

				return FALSE;
			}
		}

		return TRUE;
	}
}
