<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Unduh PDF struk dan kirim (ulang) struk WhatsApp secara manual oleh staf. */
class Struk extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		require_permission('kasir.access');
		$this->load->library(array('receipt_pdf', 'receipt_service'));
	}

	public function pdf($id = 0)
	{
		$order = $this->order_model->find((int) $id);
		if (!$order) {
			show_404();
			return;
		}
		$items = $this->order_model->items($order->id);
		$pdf = $this->receipt_pdf->render($order, $items, $this->receipt_service->store_info());
		$disp = $this->input->get('unduh') ? 'attachment' : 'inline';
		$this->output
			->set_content_type('application/pdf')
			->set_header('Content-Disposition: '.$disp.'; filename="Struk-'.$order->code.'.pdf"')
			->set_header('Cache-Control: private, no-store')
			->set_output($pdf);
	}

	public function kirim($id = 0)
	{
		if ($this->input->method() === 'post') {
			$res = $this->receipt_service->send((int) $id, TRUE);
			$this->session->set_flashdata($res[0] ? 'success' : 'error', $res[1]);
		}
		redirect('admin/pesanan/detail/'.(int) $id);
	}
}
