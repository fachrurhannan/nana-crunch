<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

	public function login()
	{
		if ($this->session->userdata('staff_id')) {
			if (staff_home() !== 'login') {
				redirect(staff_home());
			}
			$this->session->unset_userdata(array('admin_id', 'admin_name', 'staff_id', 'staff_name', 'staff_role'));
			$this->session->set_flashdata('login_error', 'Peran Anda belum memiliki izin akses apa pun. Hubungi admin.');
			redirect('login');
			return;
		}
		if ($this->session->userdata('user_id')) {
			redirect('akun');
		}

		$data = array(
			'title'      => 'Masuk - '.site('name'),
			'login_error'=> $this->session->flashdata('login_error'),
			'csrf_name'  => $this->security->get_csrf_token_name(),
			'csrf_hash'  => $this->security->get_csrf_hash(),
		);

		$this->load->view('auth/login', $data);
	}

	public function proses_login()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			redirect('auth/login');
			return;
		}

		$this->form_validation->set_rules('login', 'Username / Email', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('login_error', validation_errors('', ' '));
			redirect('auth/login');
			return;
		}

		$user = $this->user_model->find_by_login($this->input->post('login', TRUE));
		if (!$user || (int) $user->is_active !== 1 || !password_verify($this->input->post('password'), $user->password)) {
			$this->session->set_flashdata('login_error', 'Username/email atau password salah, atau akun dinonaktifkan.');
			redirect('auth/login');
			return;
		}

		$this->session->sess_regenerate(TRUE);
		$this->db->where('id', $user->id)->update('users', array('last_login' => date('Y-m-d H:i:s')));

		if (in_array($user->role, array('admin', 'manager', 'kasir', 'gudang'), TRUE)) {
			$this->session->set_userdata(array(
				'staff_id'   => (int) $user->id,
				'staff_name' => $user->name,
				'staff_role' => $user->role,
			));
			if ($user->role === 'admin') {
				$this->session->set_userdata(array('admin_id' => (int) $user->id, 'admin_name' => $user->name));
			}

			redirect(staff_home());
			return;
		}

		$this->start_customer_session($user);
		$this->session->set_flashdata('success', 'Selamat datang kembali, '.$user->name.'!');
		$this->redirect_after_login();
	}

	public function daftar()
	{
		if ($this->session->userdata('staff_id')) {
			redirect(staff_home());
		}
		if ($this->session->userdata('user_id')) {
			redirect('akun');
		}

		$this->form_validation->set_rules('name', 'Nama lengkap', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|min_length[4]|max_length[30]|is_unique[users.username]',
			array('is_unique' => 'Username sudah dipakai, silakan pilih yang lain.'));
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[120]|is_unique[users.email]',
			array('is_unique' => 'Email sudah terdaftar. Silakan login.'));
		$this->form_validation->set_rules('phone', 'No. WhatsApp', 'trim|required|regex_match[/^[0-9+\-\s]{8,20}$/]',
			array('regex_match' => 'No. WhatsApp tidak valid (8-20 digit angka).'));
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[72]');
		$this->form_validation->set_rules('passconf', 'Ulangi password', 'required|matches[password]',
			array('matches' => 'Ulangi password tidak sama dengan password.'));

		if ($this->form_validation->run()) {
			$id = $this->user_model->create_customer(
				$this->input->post('name', TRUE),
				strtolower($this->input->post('username', TRUE)),
				strtolower($this->input->post('email', TRUE)),
				$this->input->post('phone', TRUE),
				$this->input->post('password')
			);
			$user = $this->user_model->find($id);
			if ($user) {
				$this->session->sess_regenerate(TRUE);
				$this->start_customer_session($user);
				$pct = (int) site('first_discount');
				$msg = 'Akun berhasil dibuat. Selamat datang di '.site('name').'!';
				if ($pct > 0) {
					$msg .= ' Nikmati diskon '.$pct.'% untuk pesanan pertama Anda.';
				}
				$this->session->set_flashdata('success', $msg);
				$this->redirect_after_login();
			}
			$data['register_error'] = 'Pendaftaran gagal, silakan coba lagi.';
		}

		$data['title'] = 'Daftar - '.site('name');
		$this->load->view('auth/daftar', $data);
	}

	public function logout()
	{
		$this->session->unset_userdata(array(
			'admin_id', 'admin_name', 'user_id', 'user_name',
			'staff_id', 'staff_name', 'staff_role',
			'after_login', 'last_order',
		));
		$this->session->set_flashdata('success', 'Anda telah keluar. Sampai jumpa lagi!');
		redirect('login');
	}

	protected function start_customer_session($user)
	{
		$this->session->set_userdata(array('user_id' => $user->id, 'user_name' => $user->name));
	}

	protected function redirect_after_login()
	{
		$to = (string) $this->session->userdata('after_login');
		$this->session->unset_userdata('after_login');
		if ($to !== '' && preg_match('#^[a-zA-Z0-9/_\-]+$#', $to)) {
			redirect($to);
		}
		redirect('akun');
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}
