<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if ($this->router->fetch_method() === 'cari_member_ajax') {
			// Pencarian member di kasir: cukup izin kasir atau izin kelola pelanggan.
			require_staff();
			if (!has_permission('kasir.access') && !has_permission('pelanggan.manage')) {
				require_permission('kasir.access');
			}
		} else {
			require_permission('pelanggan.manage');
		}
	}

	public function index()
	{
		$q = trim((string) $this->input->get('q', TRUE));

		$this->db->where('role', 'customer');
		if ($q !== '') {
			$this->db->group_start()
				->like('name', $q)
				->or_like('username', $q)
				->or_like('phone', $q)
				->or_like('email', $q)
			->group_end();
		}
		$members = $this->db->order_by('points', 'DESC')->get('users')->result();

		$promos = $this->db->where('is_active', 1)
			->group_start()
				->where('ends_at IS NULL', NULL, FALSE)
				->or_where('ends_at >=', date('Y-m-d H:i:s'))
			->group_end()
			->order_by('value', 'DESC')
			->get('promos')
			->result();

		$detail_id = (int) $this->input->get('detail');
		$detail = NULL;
		if ($detail_id > 0) {
			$detail = $this->db->get_where('users', array('id' => $detail_id, 'role' => 'customer'))->row();
		}
		if (!$detail && !empty($members)) {
			$detail = $members[0];
		}

		$detail_orders = array();
		$favorite_size = 'L';
		$favorite_color = 'Navy / Hitam';
		if ($detail) {
			$detail_orders = $this->db->select('code, total, status, created_at')
				->where('user_id', $detail->id)
				->order_by('created_at', 'DESC')
				->limit(5)
				->get('orders')
				->result();

			$size_row = $this->db->select('oi.size, COUNT(*) AS total')
				->join('orders o', 'o.id = oi.order_id')
				->where('o.user_id', $detail->id)
				->group_by('oi.size')
				->order_by('total', 'DESC')
				->limit(1)
				->get('order_items oi')
				->row();
			if ($size_row && trim((string) $size_row->size) !== '') {
				$favorite_size = strtoupper(trim((string) $size_row->size));
			}
		}

		$stats = $this->db->select(
				'COUNT(*) AS total,
				 SUM(is_active = 1) AS active,
				 COALESCE(SUM(points), 0) AS points,
				 (SELECT COUNT(*) FROM orders o WHERE o.user_id IN (SELECT id FROM users WHERE role = "customer")) AS transactions',
				FALSE
			)
			->get_where('users', array('role' => 'customer'))
			->row();

		$data = array(
			'title'         => 'Pelanggan & Promo - '.site('name'),
			'members'       => $members,
			'promos'        => $promos,
			'detail'        => $detail,
			'detail_orders' => $detail_orders,
			'favorite_size' => $favorite_size,
			'favorite_color'=> $favorite_color,
			'stats'         => $stats,
			'q'             => $q,
			'flash'         => $this->session->flashdata('success'),
		);

		$this->load->view('pelanggan/index', $data);
	}

	public function cari_member_ajax()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		if ($q === '') {
			$this->json(array('found' => FALSE, 'message' => 'Masukkan nomor HP, username, atau nama member.'));
			return;
		}

		$member = $this->db->where('role', 'customer')
			->where('is_active', 1)
			->group_start()
				->like('phone', $q)
				->or_like('username', $q)
				->or_like('name', $q)
			->group_end()
			->order_by('points', 'DESC')
			->limit(1)
			->get('users')
			->row();

		if (!$member) {
			$this->json(array('found' => FALSE, 'message' => 'Member tidak ditemukan.'));
			return;
		}

		$tier = member_tier($member->points);
		$this->json(array(
			'found' => TRUE,
			'member' => array(
				'id' => (int) $member->id,
				'name' => $member->name,
				'username' => $member->username,
				'phone' => $member->phone,
				'email' => $member->email,
				'points' => (int) $member->points,
				'tier' => $tier->name,
			),
		));
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}
