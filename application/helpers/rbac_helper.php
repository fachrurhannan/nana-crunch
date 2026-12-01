<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('current_user_role')) {
	function current_user_role()
	{
		$CI =& get_instance();
		$role = (string) $CI->session->userdata('staff_role');

		if ($role === '' && $CI->session->userdata('admin_id')) {
			$role = 'admin';
		}

		if ($role === '') {
			$uid = (int) $CI->session->userdata('staff_id');
			if ($uid > 0) {
				$user = $CI->db->select('role')->get_where('users', array('id' => $uid))->row();
				$role = $user ? (string) $user->role : '';
			}
		}

		return $role;
	}
}

if (!function_exists('has_permission')) {
	function has_permission($permission, $role = NULL)
	{
		$CI =& get_instance();
		if ($role === NULL) {
			$role = current_user_role();
		}
		$role = (string) $role;

		if ($role === '') {
			return FALSE;
		}
		if ($role === 'admin') {
			return TRUE;
		}

		static $cache = array();
		$key = $role.'|'.$permission;

		if (!array_key_exists($key, $cache)) {
			$row = $CI->db->select('allowed')
				->get_where('role_permissions', array('role' => $role, 'permission' => $permission))
				->row();
			$cache[$key] = $row ? (int) $row->allowed === 1 : FALSE;
		}

		return $cache[$key];
	}
}

if (!function_exists('staff_home')) {
	/** Halaman pertama yang boleh dibuka peran yang sedang login. */
	function staff_home()
	{
		$map = array(
			'kasir.access'     => 'pos',
			'laporan.view'     => 'laporan',
			'opname.manage'    => 'opname',
			'riwayat.manage'   => 'riwayat',
			'pelanggan.manage' => 'pelanggan',
			'pengguna.manage'  => 'pengguna',
		);
		foreach ($map as $permission => $url) {
			if (has_permission($permission)) {
				return $url;
			}
		}
		return 'login';
	}
}

if (!function_exists('require_staff')) {
	/**
	 * Wajib login sebagai staf (admin/manager/kasir/gudang) yang masih aktif.
	 * Peran dibaca ulang dari database supaya perubahan peran atau penonaktifan akun langsung berlaku.
	 */
	function require_staff()
	{
		$CI =& get_instance();
		$uid = (int) $CI->session->userdata('staff_id');
		$user = $uid > 0
			? $CI->db->select('id, name, role, is_active')->get_where('users', array('id' => $uid))->row()
			: NULL;

		if (!$user || (int) $user->is_active !== 1 || !in_array($user->role, array('admin', 'manager', 'kasir', 'gudang'), TRUE)) {
			if ($uid > 0) {
				$CI->session->unset_userdata(array('admin_id', 'admin_name', 'staff_id', 'staff_name', 'staff_role'));
			}
			if ($CI->input->is_ajax_request()) {
				$CI->output->set_status_header(401);
				$CI->output->set_content_type('application/json');
				$CI->output->set_output(json_encode(array('ok' => FALSE, 'message' => 'Sesi berakhir, silakan login kembali.')));
				$CI->output->_display();
				exit;
			}
			$CI->session->set_flashdata('login_error', 'Silakan login sebagai staf untuk membuka halaman ini.');
			redirect('login');
			exit;
		}

		if ($CI->session->userdata('staff_role') !== $user->role) {
			$CI->session->set_userdata('staff_role', $user->role);
		}
		return $user;
	}
}

if (!function_exists('require_permission')) {
	function require_permission($permission)
	{
		require_staff();

		if (has_permission($permission)) {
			return TRUE;
		}

		$CI =& get_instance();

		if ($CI->input->is_ajax_request()) {
			$CI->output->set_status_header(403);
			$CI->output->set_content_type('application/json');
			$CI->output->set_output(json_encode(array('ok' => FALSE, 'message' => 'Akses ditolak.')));
			$CI->output->_display();
			exit;
		}

		show_error('Peran Anda tidak memiliki akses ke halaman ini. <a href="'.site_url(staff_home()).'">Kembali</a>', 403, 'Akses ditolak');
	}
}
