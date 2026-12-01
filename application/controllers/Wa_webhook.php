<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Webhook Meta (opsional): memperbarui status terkirim/dibaca/gagal pada riwayat. URL: /wa/webhook */
class Wa_webhook extends CI_Controller
{
	public function index()
	{
		$this->load->helper('env');
		$this->load->model('receipt_model');

		if ($this->input->method() === 'get') {
			$expected = (string) env('WA_WEBHOOK_VERIFY_TOKEN');
			$given = (string) $this->input->get('hub_verify_token');
			if ($expected !== '' && $this->input->get('hub_mode') === 'subscribe' && hash_equals($expected, $given)) {
				$this->output->set_content_type('text/plain')->set_output((string) $this->input->get('hub_challenge'));
				return;
			}
			$this->output->set_status_header(403)->set_output('Forbidden');
			return;
		}

		$raw = (string) file_get_contents('php://input');
		$secret = (string) env('WA_APP_SECRET');
		if ($secret !== '') {
			$sig = isset($_SERVER['HTTP_X_HUB_SIGNATURE_256']) ? (string) $_SERVER['HTTP_X_HUB_SIGNATURE_256'] : '';
			if (!hash_equals('sha256='.hash_hmac('sha256', $raw, $secret), $sig)) {
				$this->output->set_status_header(403)->set_output('Invalid signature');
				return;
			}
		}

		$data = json_decode($raw, TRUE);
		if (is_array($data) && !empty($data['entry'])) {
			foreach ($data['entry'] as $entry) {
				foreach (isset($entry['changes']) ? $entry['changes'] : array() as $change) {
					foreach (isset($change['value']['statuses']) ? $change['value']['statuses'] : array() as $st) {
						$err = '';
						if (!empty($st['errors'][0])) {
							$err = (isset($st['errors'][0]['code']) ? $st['errors'][0]['code'].' ' : '').(isset($st['errors'][0]['title']) ? $st['errors'][0]['title'] : '');
						}
						$this->receipt_model->update_delivery(
							isset($st['id']) ? (string) $st['id'] : '',
							isset($st['status']) ? substr((string) $st['status'], 0, 20) : '',
							trim($err)
						);
					}
				}
			}
		}
		$this->output->set_status_header(200)->set_output('OK');
	}
}
