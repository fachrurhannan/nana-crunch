<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('pengguna.manage');
	}

	public function index()
	{
		$users = $this->db->select('id, name, username, email, phone, role, is_active, points, created_at, last_login')
			->order_by("FIELD(role, 'admin', 'manager', 'kasir', 'gudang', 'customer')", '', FALSE)
			->order_by('id', 'ASC')
			->get('users')
			->result();

		$permission_rows = $this->db->order_by('permission', 'ASC')->get('role_permissions')->result();
		$permissions = array();
		$matrix = array();

		foreach ($permission_rows as $row) {
			if (!in_array($row->permission, $permissions, TRUE)) {
				$permissions[] = $row->permission;
			}
			$matrix[$row->role][$row->permission] = (int) $row->allowed;
		}

		$data = array(
			'title'         => 'Pengguna & RBAC - '.site('name'),
			'users'         => $users,
			'roles'         => array('admin', 'manager', 'kasir', 'gudang'),
			'permissions'   => $permissions,
			'matrix'        => $matrix,
			'max_discount'  => (int) store_setting('max_kasir_discount_percent', 10),
			'csrf_name'     => $this->security->get_csrf_token_name(),
			'csrf_hash'     => $this->security->get_csrf_hash(),
			'flash'         => $this->session->flashdata('success'),
			'me_id'         => (int) $this->session->userdata('staff_id'),
		);

		$this->load->view('pengguna/index', $data);
	}

	public function toggle_status()
	{
		$this->only_post();
		$id = (int) $this->input->post('id');

		if ($id === (int) $this->session->userdata('staff_id')) {
			$this->json(array('ok' => FALSE, 'message' => 'Tidak dapat menonaktifkan akun sendiri.'), 422);
			return;
		}

		$user = $this->db->get_where('users', array('id' => $id))->row();
		if (!$user) {
			$this->json(array('ok' => FALSE, 'message' => 'Pengguna tidak ditemukan.'), 404);
			return;
		}

		$is_active = (int) $user->is_active === 1 ? 0 : 1;
		$this->db->where('id', $id)->update('users', array('is_active' => $is_active));

		$this->json(array('ok' => TRUE, 'is_active' => $is_active, 'message' => 'Status '.$user->name.' diperbarui.'));
	}

	public function simpan_permission()
	{
		$this->only_post();
		$role = (string) $this->input->post('role', TRUE);
		$permission = (string) $this->input->post('permission', TRUE);
		$allowed = (int) $this->input->post('allowed') === 1 ? 1 : 0;
		$roles = array('manager', 'kasir', 'gudang'); // admin selalu punya semua izin

		if (!in_array($role, $roles, TRUE) || $permission === '' || !preg_match('/^[a-z_]+\.[a-z_]+$/', $permission)) {
			$this->json(array('ok' => FALSE, 'message' => 'Role atau izin tidak valid.'), 422);
			return;
		}

		$known = $this->db->where('permission', $permission)->count_all_results('role_permissions');
		if ($known < 1) {
			$this->json(array('ok' => FALSE, 'message' => 'Izin tidak dikenal.'), 422);
			return;
		}

		$this->db->replace('role_permissions', array('role' => $role, 'permission' => $permission, 'allowed' => $allowed));
		$this->json(array('ok' => TRUE, 'message' => 'Izin diperbarui.'));
	}

	public function simpan_diskon()
	{
		$this->only_post();
		$value = (int) $this->input->post('max_discount');

		if ($value < 0 || $value > 100) {
			$this->json(array('ok' => FALSE, 'message' => 'Batas diskon harus 0-100 persen.'), 422);
			return;
		}

		$this->db->where('setting_key', 'max_kasir_discount_percent')
			->update('store_settings', array('setting_value' => (string) $value, 'updated_at' => date('Y-m-d H:i:s')));

		$this->json(array('ok' => TRUE, 'message' => 'Batas diskon kasir disimpan.', 'value' => $value));
	}

	protected function only_post()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			$this->json(array('ok' => FALSE, 'message' => 'Metode tidak diizinkan.'), 405);
			$this->output->_display();
			exit;
		}
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}
