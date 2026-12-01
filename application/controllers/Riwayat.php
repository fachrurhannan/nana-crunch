<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('riwayat.manage');
	}

	public function index()
	{
		$tanggal = (string) $this->input->get('tanggal');
		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || date('Y-m-d', strtotime($tanggal)) !== $tanggal) {
			$tanggal = date('Y-m-d');
		}
		$status = (string) $this->input->get('status');
		$q = trim((string) $this->input->get('q', TRUE));

		$start = $tanggal.' 00:00:00';
		$end = $tanggal.' 23:59:59';

		$kpi = $this->db->select(
				'COUNT(*) AS orders,
				 COALESCE(SUM(total), 0) AS omzet,
				 (SELECT COUNT(*) FROM returns r WHERE r.created_at BETWEEN '.$this->db->escape($start).' AND '.$this->db->escape($end).') AS retur,
				 (SELECT COALESCE(SUM(oi.qty), 0) FROM order_items oi JOIN orders o2 ON o2.id = oi.order_id WHERE o2.created_at BETWEEN '.$this->db->escape($start).' AND '.$this->db->escape($end).' AND o2.status <> "batal") AS items',
				FALSE
			)
			->where('created_at BETWEEN '.$this->db->escape($start).' AND '.$this->db->escape($end), NULL, FALSE)
			->where('status <>', 'batal')
			->get('orders')
			->row();

		$this->db->select('o.*, u.name AS member_name, COALESCE(rs.return_types, "") AS return_types')
			->join('users u', 'u.id = o.user_id', 'left')
			->join('(SELECT order_id, GROUP_CONCAT(type) AS return_types FROM returns GROUP BY order_id) rs', 'rs.order_id = o.id', 'left', FALSE);
		if ($q !== '') {
			$this->db->group_start()
				->like('o.code', $q)
				->or_like('o.customer_name', $q)
				->or_like('o.phone', $q)
			->group_end();
		}
		if (in_array($status, array('pending', 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'selesai', 'batal'), TRUE)) {
			$this->db->where('o.status', $status);
		}
		$orders = $this->db->where('o.created_at BETWEEN '.$this->db->escape($start).' AND '.$this->db->escape($end), NULL, FALSE)
			->order_by('o.created_at', 'DESC')
			->limit(120)
			->get('orders o')
			->result();

		$returns = $this->db->select('r.*, o.code AS order_code, o.customer_name')
			->join('orders o', 'o.id = r.order_id')
			->order_by('r.created_at', 'DESC')
			->limit(12)
			->get('returns r')
			->result();

		$data = array(
			'title'          => 'Riwayat Transaksi & Retur - '.site('name'),
			'tanggal'        => $tanggal,
			'status'         => $status,
			'q'              => $q,
			'kpi'            => $kpi,
			'orders'         => $orders,
			'returns'        => $returns,
			'can_process'    => has_permission('retur.process'),
			'csrf_name'      => $this->security->get_csrf_token_name(),
			'csrf_hash'      => $this->security->get_csrf_hash(),
			'flash'          => $this->session->flashdata('success'),
		);

		$this->load->view('riwayat/index', $data);
	}

	public function detail_ajax($order_id = 0)
	{
		$order = $this->db->get_where('orders', array('id' => (int) $order_id))->row();
		if (!$order) {
			$this->json(array('ok' => FALSE, 'message' => 'Transaksi tidak ditemukan.'), 404);
			return;
		}

		$items = $this->db->select('oi.*, p.sku, COALESCE(rs.returned_qty, 0) AS returned_qty')
			->join('products p', 'p.id = oi.product_id', 'left')
			->join('(
				SELECT order_item_id, SUM(qty) AS returned_qty
				FROM returns
				WHERE order_item_id IS NOT NULL
				GROUP BY order_item_id
			) rs', 'rs.order_item_id = oi.id', 'left', FALSE)
			->where('oi.order_id', $order->id)
			->get('order_items oi')
			->result();

		$returns = $this->db->where('order_id', $order->id)->order_by('created_at', 'DESC')->get('returns')->result();

		$product_ids = array();
		foreach ($items as $item) {
			if ((int) $item->product_id > 0) {
				$product_ids[] = (int) $item->product_id;
			}
		}
		$variant_stocks = array();
		if (!empty($product_ids)) {
			$variant_rows = $this->db->select('product_id, size, stock')
				->where_in('product_id', array_unique($product_ids))
				->get('product_sizes')
				->result();
			foreach ($variant_rows as $variant) {
				$variant_stocks[$variant->product_id][$variant->size] = (int) $variant->stock;
			}
		}

		$html = $this->load->view('riwayat/detail_ajax', array(
			'order' => $order,
			'items' => $items,
			'returns' => $returns,
			'can_process' => has_permission('retur.process'),
			'variant_stocks' => $variant_stocks,
		), TRUE);

		$this->json(array('ok' => TRUE, 'html' => $html));
	}

	public function proses_retur()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			$this->json(array('ok' => FALSE, 'message' => 'Metode tidak diizinkan.'), 405);
			return;
		}
		if (!has_permission('retur.process')) {
			$this->json(array('ok' => FALSE, 'message' => 'Anda tidak memiliki izin memproses retur.'), 403);
			return;
		}

		$order_id = (int) $this->input->post('order_id');
		$item_id = (int) $this->input->post('item_id');
		$type = (string) $this->input->post('type', TRUE);
		$size_from = strtoupper(trim((string) $this->input->post('size_from', TRUE)));
		$size_to = strtoupper(trim((string) $this->input->post('size_to', TRUE)));
		$qty = (int) $this->input->post('qty');
		$reason = trim((string) $this->input->post('reason', TRUE));
		$sizes = size_list();

		if (!in_array($type, array('tukar_ukuran', 'refund_dana'), TRUE) || $order_id <= 0 || $item_id <= 0 || $qty <= 0) {
			$this->json(array('ok' => FALSE, 'message' => 'Data retur tidak lengkap.'), 422);
			return;
		}
		if (!in_array($size_from, $sizes, TRUE) || ($type === 'tukar_ukuran' && !in_array($size_to, $sizes, TRUE))) {
			$this->json(array('ok' => FALSE, 'message' => 'Ukuran tidak valid.'), 422);
			return;
		}

		$item = $this->db->select('oi.*, p.id AS product_row_id, COALESCE(rs.returned_qty, 0) AS returned_qty')
			->join('products p', 'p.id = oi.product_id', 'left')
			->join('(SELECT order_item_id, SUM(qty) AS returned_qty FROM returns WHERE order_item_id IS NOT NULL GROUP BY order_item_id) rs', 'rs.order_item_id = oi.id', 'left', FALSE)
			->where('oi.id', $item_id)
			->where('oi.order_id', $order_id)
			->get('order_items oi')
			->row();

		if (!$item || !$item->product_row_id) {
			$this->json(array('ok' => FALSE, 'message' => 'Item transaksi tidak ditemukan.'), 404);
			return;
		}
		if ($qty > ((int) $item->qty - (int) $item->returned_qty)) {
			$this->json(array('ok' => FALSE, 'message' => 'Jumlah retur melebihi sisa item.'), 422);
			return;
		}

		if ((string) $item->size !== '' && strtoupper((string) $item->size) !== $size_from) {
			$this->json(array('ok' => FALSE, 'message' => 'Ukuran asal tidak sesuai dengan item yang dibeli ('.$item->size.').'), 422);
			return;
		}
		if ($type === 'tukar_ukuran' && $size_to === $size_from) {
			$this->json(array('ok' => FALSE, 'message' => 'Ukuran tujuan harus berbeda dari ukuran asal.'), 422);
			return;
		}

		$product_id = (int) $item->product_row_id;
		$return_no = 'RET-'.date('ymd').'-'.strtoupper(random_string('alnum', 4));
		$processed_by = (string) ($this->session->userdata('staff_name') ?: $this->session->userdata('admin_name'));

		$this->db->trans_start();

		$this->db->insert('returns', array(
			'return_no'     => $return_no,
			'order_id'      => $order_id,
			'order_item_id' => $item_id,
			'product_id'    => $product_id,
			'type'          => $type,
			'size_from'     => $size_from,
			'size_to'       => $type === 'tukar_ukuran' ? $size_to : NULL,
			'qty'           => $qty,
			'amount'        => $type === 'refund_dana' ? (int) round(((float) $item->subtotal / max(1, (int) $item->qty)) * $qty) : 0,
			'reason'        => $reason !== '' ? $reason : NULL,
			'status'        => 'selesai',
			'processed_by'  => $processed_by !== '' ? $processed_by : 'Sistem',
		));

		if ($type === 'refund_dana') {
			$this->db->set('stock', 'stock + '.$qty, FALSE)
				->where('product_id', $product_id)
				->where('size', $size_from)
				->update('product_sizes');
		} else {
			$target = $this->db->select('stock')
				->where('product_id', $product_id)
				->where('size', $size_to)
				->get('product_sizes')
				->row();

			if (!$target || (int) $target->stock < $qty) {
				$this->db->trans_rollback();
				$this->json(array('ok' => FALSE, 'message' => 'Stok ukuran tujuan tidak mencukupi.'), 422);
				return;
			}

			$this->db->set('stock', 'stock - '.$qty, FALSE)
				->where('product_id', $product_id)
				->where('size', $size_to)
				->update('product_sizes');
			$this->db->set('stock', 'stock + '.$qty, FALSE)
				->where('product_id', $product_id)
				->where('size', $size_from)
				->update('product_sizes');
		}

		$this->db->set('stock', '(SELECT COALESCE(SUM(stock), 0) FROM product_sizes pv WHERE pv.product_id = '.$product_id.')', FALSE)
			->where('id', $product_id)
			->update('products');

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->json(array('ok' => FALSE, 'message' => 'Gagal memproses retur.'), 500);
			return;
		}

		$this->json(array('ok' => TRUE, 'message' => 'Retur '.$return_no.' berhasil diproses.', 'return_no' => $return_no));
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}
