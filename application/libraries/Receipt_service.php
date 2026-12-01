<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Alur pengiriman struk WhatsApp: validasi, klaim sekali-kirim, buat PDF, unggah, kirim, catat riwayat.
 * send() mengembalikan array(ok, pesan, state) dengan state sent|failed|skipped|busy.
 */
class Receipt_service
{
	protected $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->helper('env');
		$this->CI->load->model('receipt_model');
		$this->CI->load->library(array('whatsapp_cloud', 'receipt_pdf'));
	}

	public function store_info()
	{
		return array('name' => site('name'), 'address' => site('address'), 'phone' => site('phone'), 'hours' => site('hours'));
	}

	public function send($order_id, $manual = FALSE)
	{
		$CI = $this->CI;
		$wa = $CI->whatsapp_cloud;
		$model = $CI->receipt_model;

		$order = $CI->order_model->find((int) $order_id);
		if (!$order) {
			return array(FALSE, 'Pesanan tidak ditemukan.', 'failed');
		}
		if ($order->status === 'batal') {
			return array(FALSE, 'Struk tidak dikirim untuk pesanan yang dibatalkan.', 'skipped');
		}
		if (!$wa->enabled()) {
			return $manual
				? array(FALSE, 'Pengiriman WhatsApp dinonaktifkan (WA_ENABLED=false di .env).', 'skipped')
				: array(TRUE, '', 'skipped');
		}

		$model->ensure($order);
		if (!$model->claim($order->id)) {
			$row = $model->get($order->id);
			if ($row && $row->status === 'sent') {
				return array(TRUE, 'Struk sudah pernah dikirim ke pelanggan, tidak dikirim ulang.', 'sent');
			}
			return array(FALSE, 'Pengiriman struk untuk pesanan ini sedang diproses.', 'busy');
		}

		try {
			if (!$wa->configured()) {
				return $this->fail($order, '', 0, 'CONFIG', 'Konfigurasi WhatsApp belum lengkap: isi WA_ACCESS_TOKEN dan WA_PHONE_NUMBER_ID di file .env.', '', NULL);
			}

			// Nomor selalu dari data pesanan ini saja.
			$norm = Whatsapp_cloud::normalize_phone($order->phone);
			if (!$norm[0]) {
				return $this->fail($order, (string) $order->phone, 0, 'PHONE', $norm[1], '', NULL);
			}
			$to = $norm[1];

			$items = $CI->order_model->items($order->id);
			$pdf = $CI->receipt_pdf->render($order, $items, $this->store_info());
			$filename = 'Struk-'.$order->code.'.pdf';

			$up = $wa->upload_pdf($pdf, $filename);
			if (!$up[0]) {
				return $this->fail($order, $to, $up[2]['http'], $up[2]['error_code'], 'Unggah struk gagal: '.$up[2]['error_message'], $up[2]['raw'], NULL);
			}

			$sent = $wa->send_document($to, $up[1], $filename, $order->customer_name, $order->code);
			if (!$sent[0]) {
				return $this->fail($order, $to, $sent[2]['http'], $sent[2]['error_code'], $sent[2]['error_message'], $sent[2]['raw'], $up[1]);
			}

			$model->mark_sent($order->id, $to, $sent[1]);
			$model->add_log($order, $to, 'sent', $sent[2]['http'], '', '', $sent[1], $up[1], $sent[2]['raw']);
			return array(TRUE, 'Struk WhatsApp terkirim ke '.$order->phone.'.', 'sent');
		} catch (Exception $e) {
			return $this->fail($order, (string) $order->phone, 0, 'EXCEPTION', 'Kesalahan sistem: '.$e->getMessage(), '', NULL);
		} catch (Error $e) {
			return $this->fail($order, (string) $order->phone, 0, 'EXCEPTION', 'Kesalahan sistem: '.$e->getMessage(), '', NULL);
		}
	}

	protected function fail($order, $phone, $http, $code, $message, $raw, $media_id)
	{
		$this->CI->receipt_model->mark_failed($order->id, $message);
		$this->CI->receipt_model->add_log($order, $phone, 'failed', $http, $code, $message, NULL, $media_id, $raw);
		log_message('error', 'Struk WA gagal ['.$order->code.']: '.$message);
		return array(FALSE, $message, 'failed');
	}
}
