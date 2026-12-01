<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan extends Admin_Controller {

	protected $per_page = 12;

	public function index()
	{
		$status = $this->input->get('status', TRUE);
		$q      = trim((string) $this->input->get('q', TRUE));
		$total  = $this->order_model->count_all($status, $q);
		$page   = min($this->current_page(), max(1, (int) ceil($total / $this->per_page)));
		$offset = ($page - 1) * $this->per_page;

		$data['title']      = 'Pesanan Masuk';
		$data['orders']     = $this->order_model->get_all($status, $this->per_page, $offset, $q);
		$data['status']     = $status;
		$data['q']          = $q;
		$data['pagination'] = $this->paginate(site_url('admin/pesanan'), $total, $this->per_page);
		$this->render_admin('admin/pesanan/index', $data);
	}

	public function detail($id = 0)
	{
		$order = $this->order_model->find($id);
		if (!$order) {
			show_404();
		}
		$data['title']    = 'Pesanan '.$order->code;
		$data['order']    = $order;
		$data['items']    = $this->order_model->items($order->id);
		$data['statuses'] = $this->order_model->statuses;
		$this->load->model('receipt_model');
		$data['wa_receipt'] = $this->receipt_model->get($order->id);
		$data['wa_logs']    = $this->receipt_model->logs($order->id);
		$this->render_admin('admin/pesanan/detail', $data);
	}

	public function status($id = 0)
	{
		if ($this->input->method() === 'post') {
			$res = $this->order_model->update_status($id, $this->input->post('status'));
			$ok  = $res[0];
			$msg = $res[1];
			$wa  = isset($res[2]) ? $res[2] : NULL;
			if ($ok && is_array($wa) && $wa[2] === 'sent') {
				$msg .= ' '.$wa[1];
			}
			$this->session->set_flashdata($ok ? 'success' : 'error', $msg);
			if ($ok && is_array($wa) && !$wa[0]) {
				$this->session->set_flashdata('error', 'Status tersimpan, tetapi struk WhatsApp belum terkirim: '.$wa[1].' Buka kartu "Struk WhatsApp" untuk kirim ulang.');
			}
		}
		redirect('admin/pesanan/detail/'.(int) $id);
	}
}
