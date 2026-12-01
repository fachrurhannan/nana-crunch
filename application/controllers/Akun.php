<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Akun pelanggan: profil, ganti password, riwayat pesanan, rewards.
 */
class Akun extends Customer_Controller {

	public function index()
	{
		$this->form_validation->set_rules('name', 'Nama lengkap', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[120]|callback__cb_email');
		$this->form_validation->set_rules('phone', 'No. WhatsApp', 'trim|required|regex_match[/^[0-9+\-\s]{8,20}$/]',
			array('regex_match' => 'No. WhatsApp tidak valid (8-20 digit angka).'));
		$this->form_validation->set_rules('address', 'Alamat', 'trim|max_length[500]');

		if ($this->form_validation->run()) {
			$this->user_model->update_profile($this->me->id, array(
				'name'    => $this->input->post('name', TRUE),
				'email'   => strtolower($this->input->post('email', TRUE)),
				'phone'   => $this->input->post('phone', TRUE),
				'address' => $this->input->post('address', TRUE),
			));
			$this->session->set_userdata('user_name', $this->input->post('name', TRUE));
			$this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
			redirect('akun');
		}

		$data['title']  = 'Profil Saya - '.site('name');
		$data['me']     = $this->me;
		$data['tab']    = 'profil';
		$data['orders_total'] = $this->order_model->count_by_user($this->me->id);
		$this->render('akun/profil', $data);
	}

	public function password()
	{
		$this->form_validation->set_rules('old_password', 'Password lama', 'required');
		$this->form_validation->set_rules('new_password', 'Password baru', 'required|min_length[6]|max_length[72]');
		$this->form_validation->set_rules('confirm', 'Ulangi password baru', 'required|matches[new_password]');

		if ($this->form_validation->run()) {
			if (password_verify($this->input->post('old_password'), $this->me->password)) {
				$this->user_model->update_password($this->me->id, $this->input->post('new_password'));
				$this->session->set_flashdata('success', 'Password berhasil diganti.');
				redirect('akun/password');
			}
			$data['pw_error'] = 'Password lama salah.';
		}

		$data['title'] = 'Ganti Password - '.site('name');
		$data['me']    = $this->me;
		$data['tab']   = 'password';
		$this->render('akun/password', $data);
	}

	/** Daftar pesanan, atau detail + pelacakan bila kode diberikan. */
	public function pesanan($code = '')
	{
		$data['me']  = $this->me;
		$data['tab'] = 'pesanan';

		if ($code !== '') {
			$order = $this->order_model->find_by_user_code($this->me->id, $code);
			if (!$order) {
				show_404();
			}
			$data['title'] = 'Pesanan '.$order->code.' - '.site('name');
			$data['order'] = $order;
			$data['items'] = $this->order_model->items($order->id);
			$this->render('akun/pesanan_detail', $data);
			return;
		}

		$total  = $this->order_model->count_by_user($this->me->id);
		$per    = 10;
		$page   = min($this->current_page(), max(1, (int) ceil($total / $per)));
		$data['title']      = 'Pesanan Saya - '.site('name');
		$data['orders']     = $this->order_model->get_by_user($this->me->id, $per, ($page - 1) * $per);
		$data['pagination'] = $this->paginate(site_url('akun/pesanan'), $total, $per);
		$this->render('akun/pesanan', $data);
	}

	public function rewards()
	{
		$data['title'] = 'Rewards - '.site('name');
		$data['me']    = $this->me;
		$data['tab']   = 'rewards';
		$data['tier']  = member_tier($this->me->points);
		$data['first_order_eligible'] = $this->order_model->first_order_discount($this->me->id, 1000000) > 0;
		$this->render('akun/rewards', $data);
	}

	/** Email tidak boleh dipakai akun lain. */
	public function _cb_email($val)
	{
		if ($this->user_model->email_exists(strtolower($val), $this->me->id)) {
			$this->form_validation->set_message('_cb_email', 'Email sudah dipakai akun lain.');
			return FALSE;
		}
		return TRUE;
	}
}
