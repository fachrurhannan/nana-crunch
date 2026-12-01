<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard extends Admin_Controller {

	public function index()
	{
		$data['title']        = 'Dashboard';
		$data['stats']        = $this->order_model->stats();
		$data['total_produk'] = $this->product_model->count_all();
		$data['recent']       = $this->order_model->get_all(NULL, 6, 0);
		$data['low_stock']    = $this->product_model->low_stock(5, 8);
		$data['monthly']      = $this->monthly_revenue(12);
		$data['by_category']  = $this->db->query("SELECT COALESCE(c.name, 'Lainnya') AS name, SUM(oi.subtotal) AS total
			FROM order_items oi
			JOIN orders o ON o.id = oi.order_id AND o.status <> 'batal'
			LEFT JOIN products p ON p.id = oi.product_id
			LEFT JOIN categories c ON c.id = p.category_id
			GROUP BY c.id, c.name ORDER BY total DESC LIMIT 5")->result();
		$data['top_products'] = $this->db->query("SELECT oi.product_name AS name, SUM(oi.qty) AS qty, SUM(oi.subtotal) AS total
			FROM order_items oi JOIN orders o ON o.id = oi.order_id AND o.status <> 'batal'
			GROUP BY oi.product_id, oi.product_name ORDER BY qty DESC LIMIT 4")->result();
		$data['total_members'] = $this->db->where('role', 'customer')->count_all_results('users');
		$this->render_admin('admin/dashboard', $data);
	}

	/** Omzet per bulan (tanpa pesanan batal) untuk N bulan terakhir, bulan kosong diisi 0. */
	protected function monthly_revenue($n)
	{
		$rows = $this->db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, SUM(total) AS total
			FROM orders WHERE status <> 'batal' AND created_at >= DATE_SUB(DATE_FORMAT(NOW(), '%Y-%m-01'), INTERVAL ".((int) $n - 1)." MONTH)
			GROUP BY ym")->result();
		$by = array();
		foreach ($rows as $r) { $by[$r->ym] = (float) $r->total; }
		$out = array();
		for ($i = $n - 1; $i >= 0; $i--) {
			$t = strtotime('first day of this month -'.$i.' month');
			$k = date('Y-m', $t);
			$out[] = array('label' => date('M', $t), 'value' => isset($by[$k]) ? $by[$k] : 0);
		}
		return $out;
	}

	public function password()
	{
		$this->form_validation->set_rules('old_password', 'Password lama', 'required');
		$this->form_validation->set_rules('new_password', 'Password baru', 'required|min_length[6]');
		$this->form_validation->set_rules('confirm', 'Konfirmasi password', 'required|matches[new_password]');

		if ($this->form_validation->run()) {
			$user = $this->user_model->find($this->session->userdata('admin_id'));
			if ($user && password_verify($this->input->post('old_password'), $user->password)) {
				$this->user_model->update_password($user->id, $this->input->post('new_password'));
				$this->session->set_flashdata('success', 'Password berhasil diganti.');
				redirect('admin');
			}
			$data['pw_error'] = 'Password lama salah.';
		}
		$data['title'] = 'Ganti Password';
		$this->render_admin('admin/password', $data);
	}
}
