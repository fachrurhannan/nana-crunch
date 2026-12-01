<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Status dan riwayat pengiriman struk WhatsApp (tabel wa_receipts dan wa_receipt_logs). */
class Receipt_model extends CI_Model
{
	public function get($order_id)
	{
		return $this->db->get_where('wa_receipts', array('order_id' => (int) $order_id))->row();
	}

	public function logs($order_id, $limit = 20)
	{
		return $this->db->order_by('id', 'DESC')->limit((int) $limit)
			->get_where('wa_receipt_logs', array('order_id' => (int) $order_id))->result();
	}

	/** Satu baris per pesanan (UNIQUE order_id) sehingga struk tidak pernah ganda. */
	public function ensure($order)
	{
		$this->db->query(
			'INSERT IGNORE INTO wa_receipts (order_id, invoice_no, phone, status) VALUES (?, ?, ?, ?)',
			array((int) $order->id, $order->code, (string) $order->phone, 'pending')
		);
	}

	/** Klaim atomik: hanya satu proses yang boleh mengirim. Status "sent" tidak pernah bisa diklaim lagi. */
	public function claim($order_id)
	{
		$this->db->query(
			"UPDATE wa_receipts SET status = 'sending', attempts = attempts + 1, claimed_at = NOW(), last_error = NULL
			 WHERE order_id = ? AND (status IN ('pending','failed') OR (status = 'sending' AND claimed_at < (NOW() - INTERVAL 5 MINUTE)))",
			array((int) $order_id)
		);
		return $this->db->affected_rows() === 1;
	}

	public function mark_sent($order_id, $phone, $message_id)
	{
		$this->db->where('order_id', (int) $order_id)->update('wa_receipts', array(
			'status' => 'sent', 'phone' => $phone, 'wa_message_id' => $message_id,
			'delivery_status' => 'sent', 'last_error' => NULL, 'sent_at' => date('Y-m-d H:i:s'),
		));
	}

	public function mark_failed($order_id, $message)
	{
		$this->db->where('order_id', (int) $order_id)->update('wa_receipts', array(
			'status' => 'failed', 'last_error' => mb_substr_safe((string) $message, 250),
		));
	}

	public function add_log($order, $phone, $status, $http, $code, $message, $message_id, $media_id, $raw)
	{
		$this->db->insert('wa_receipt_logs', array(
			'order_id'      => (int) $order->id,
			'invoice_no'    => $order->code,
			'phone'         => (string) $phone,
			'status'        => $status,
			'http_status'   => (int) $http,
			'error_code'    => (string) $code,
			'error_message' => mb_substr_safe((string) $message, 500),
			'wa_message_id' => $message_id,
			'media_id'      => $media_id,
			'response_body' => $raw,
			'created_at'    => date('Y-m-d H:i:s'),
		));
	}

	/** Dipanggil webhook Meta: sent / delivered / read / failed. */
	public function update_delivery($message_id, $delivery, $error = '')
	{
		if ($message_id === '') {
			return;
		}
		$this->db->where('wa_message_id', $message_id)->update('wa_receipts', array('delivery_status' => $delivery));
		$this->db->where('wa_message_id', $message_id)->update('wa_receipt_logs', array(
			'delivery_status' => $delivery,
			'delivery_error'  => $error !== '' ? mb_substr_safe($error, 250) : NULL,
		));
	}
}
