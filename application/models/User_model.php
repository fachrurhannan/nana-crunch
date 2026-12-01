<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function find_by_username($username)
	{
		return $this->db->get_where('users', array('username' => $username))->row();
	}

	/** Cari berdasarkan username ATAU email. */
	public function find_by_login($login)
	{
		return $this->db->group_start()
				->where('username', $login)
				->or_where('email', $login)
			->group_end()
			->limit(1)
			->get('users')->row();
	}

	public function find($id)
	{
		return $this->db->get_where('users', array('id' => (int) $id))->row();
	}

	public function username_exists($username, $except_id = 0)
	{
		$this->db->where('username', $username);
		if ($except_id) {
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('users') > 0;
	}

	public function email_exists($email, $except_id = 0)
	{
		$this->db->where('email', $email);
		if ($except_id) {
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('users') > 0;
	}

	public function create_customer($name, $username, $email, $phone, $plain_password)
	{
		$this->db->insert('users', array(
			'name'       => $name,
			'username'   => $username,
			'email'      => $email,
			'phone'      => $phone,
			'password'   => password_hash($plain_password, PASSWORD_DEFAULT),
			'role'       => 'customer',
			'points'     => 0,
			'created_at' => date('Y-m-d H:i:s'),
		));
		return $this->db->insert_id();
	}

	public function update_profile($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('users', $data);
	}

	public function update_password($id, $plain)
	{
		return $this->db->where('id', (int) $id)
			->update('users', array('password' => password_hash($plain, PASSWORD_DEFAULT)));
	}

	/** Tambah / kurangi poin (tidak pernah di bawah 0). */
	public function add_points($id, $delta)
	{
		$delta = (int) $delta;
		if ($delta === 0) {
			return;
		}
		if ($delta > 0) {
			$this->db->set('points', 'points + '.$delta, FALSE);
		} else {
			$this->db->set('points', 'GREATEST(points - '.abs($delta).', 0)', FALSE);
		}
		$this->db->where('id', (int) $id)->update('users');
	}
}
