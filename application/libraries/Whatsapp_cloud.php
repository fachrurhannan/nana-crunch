<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Klien WhatsApp Business Cloud API (Meta). Semua konfigurasi dari .env:
 * WA_ENABLED, WA_ACCESS_TOKEN, WA_PHONE_NUMBER_ID, WA_API_VERSION, WA_USE_TEMPLATE,
 * WA_TEMPLATE_NAME, WA_TEMPLATE_LANG, WA_VERIFY_SSL, WA_CA_BUNDLE, WA_TIMEOUT.
 */
class Whatsapp_cloud
{
	protected $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->helper('env');
	}

	public function enabled()
	{
		return env_bool('WA_ENABLED', FALSE);
	}

	public function configured()
	{
		return env('WA_ACCESS_TOKEN') !== '' && env('WA_PHONE_NUMBER_ID') !== '';
	}

	public function use_template()
	{
		return env_bool('WA_USE_TEMPLATE', TRUE);
	}

	/** Normalisasi nomor Indonesia ke format internasional tanpa plus. Return array(ok, nomor|pesan). */
	public static function normalize_phone($raw)
	{
		$d = preg_replace('/\D+/', '', (string) $raw);
		if ($d === '') {
			return array(FALSE, 'Nomor WhatsApp pelanggan kosong.');
		}
		if (strpos($d, '00') === 0) {
			$d = substr($d, 2);
		}
		if (strpos($d, '0') === 0) {
			$d = '62'.substr($d, 1);
		} elseif (strpos($d, '8') === 0) {
			$d = '62'.$d;
		}
		if (!preg_match('/^62[1-9][0-9]{7,12}$/', $d)) {
			return array(FALSE, 'Nomor WhatsApp tidak valid: '.$raw);
		}
		return array(TRUE, $d);
	}

	/** Unggah PDF ke Meta, return array(ok, media_id, result). */
	public function upload_pdf($binary, $filename)
	{
		$tmp = tempnam(sys_get_temp_dir(), 'nc_');
		if ($tmp === FALSE || file_put_contents($tmp, $binary) === FALSE) {
			return array(FALSE, NULL, $this->err(0, 'LOCAL', 'Gagal membuat berkas sementara untuk struk.'));
		}
		$res = $this->request($this->url(env('WA_PHONE_NUMBER_ID').'/media'), array(
			'messaging_product' => 'whatsapp',
			'type'              => 'application/pdf',
			'file'              => new CURLFile($tmp, 'application/pdf', $filename),
		), FALSE);
		@unlink($tmp);
		if ($res['ok'] && !empty($res['data']['id'])) {
			return array(TRUE, (string) $res['data']['id'], $res);
		}
		if ($res['ok']) {
			$res = $this->err($res['http'], 'NO_MEDIA_ID', 'Meta tidak mengembalikan ID media.');
		}
		return array(FALSE, NULL, $res);
	}

	/** Kirim pesan dokumen (template atau bebas). Return array(ok, message_id, result). */
	public function send_document($to, $media_id, $filename, $customer_name, $invoice)
	{
		$name = trim(preg_replace('/\s+/', ' ', (string) $customer_name));
		$name = $name !== '' ? mb_substr_safe($name, 60) : 'Pelanggan';

		if ($this->use_template()) {
			$payload = array(
				'messaging_product' => 'whatsapp',
				'recipient_type'    => 'individual',
				'to'                => $to,
				'type'              => 'template',
				'template'          => array(
					'name'       => env('WA_TEMPLATE_NAME', 'struk_pesanan'),
					'language'   => array('code' => env('WA_TEMPLATE_LANG', 'id')),
					'components' => array(
						array('type' => 'header', 'parameters' => array(
							array('type' => 'document', 'document' => array('id' => $media_id, 'filename' => $filename)),
						)),
						array('type' => 'body', 'parameters' => array(
							array('type' => 'text', 'text' => $name),
							array('type' => 'text', 'text' => $invoice),
						)),
					),
				),
			);
		} else {
			$payload = array(
				'messaging_product' => 'whatsapp',
				'recipient_type'    => 'individual',
				'to'                => $to,
				'type'              => 'document',
				'document'          => array('id' => $media_id, 'filename' => $filename, 'caption' => $this->caption($name, $invoice)),
			);
		}

		$res = $this->request($this->url(env('WA_PHONE_NUMBER_ID').'/messages'), json_encode($payload), TRUE);
		if ($res['ok'] && !empty($res['data']['messages'][0]['id'])) {
			return array(TRUE, (string) $res['data']['messages'][0]['id'], $res);
		}
		if ($res['ok']) {
			$res = $this->err($res['http'], 'NO_MESSAGE_ID', 'Meta tidak mengembalikan ID pesan.');
		}
		return array(FALSE, NULL, $res);
	}

	/** Teks pesan (dipakai pada mode non-template; template di Meta harus berisi teks yang sama). */
	public function caption($name, $invoice)
	{
		return "Struk pesanan ".$invoice." atas nama ".$name." - Nana Crunch";
	}

	/* ---------- HTTP ---------- */

	protected function url($path)
	{
		return 'https://graph.facebook.com/'.env('WA_API_VERSION', 'v21.0').'/'.$path;
	}

	protected function err($http, $code, $message)
	{
		return array('ok' => FALSE, 'http' => $http, 'data' => array(), 'error_code' => (string) $code, 'error_message' => $message, 'raw' => '');
	}

	protected function request($url, $body, $json)
	{
		if (!function_exists('curl_init')) {
			return $this->err(0, 'NO_CURL', 'Ekstensi cURL PHP belum aktif (aktifkan extension=curl di php.ini).');
		}
		$ch = curl_init($url);
		$headers = array('Authorization: Bearer '.env('WA_ACCESS_TOKEN'));
		if ($json) {
			$headers[] = 'Content-Type: application/json';
		}
		$opts = array(
			CURLOPT_POST           => TRUE,
			CURLOPT_POSTFIELDS     => $body,
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT        => max(5, (int) env('WA_TIMEOUT', 25)),
			CURLOPT_SSL_VERIFYPEER => env_bool('WA_VERIFY_SSL', TRUE),
			CURLOPT_SSL_VERIFYHOST => env_bool('WA_VERIFY_SSL', TRUE) ? 2 : 0,
		);
		if (env('WA_CA_BUNDLE') !== '') {
			$opts[CURLOPT_CAINFO] = env('WA_CA_BUNDLE');
		}
		curl_setopt_array($ch, $opts);
		$raw = curl_exec($ch);
		$http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$errno = curl_errno($ch);
		$error = curl_error($ch);
		curl_close($ch);

		if ($raw === FALSE) {
			$hint = $errno === 60 || $errno === 77
				? ' Sertifikat SSL tidak dikenali: isi WA_CA_BUNDLE di .env dengan jalur cacert.pem (lihat panduan).'
				: '';
			return $this->err(0, 'CURL_'.$errno, 'Tidak dapat menghubungi WhatsApp API ('.$error.').'.$hint);
		}

		$data = json_decode($raw, TRUE);
		if (!is_array($data)) {
			$data = array();
		}
		if ($http >= 200 && $http < 300 && empty($data['error'])) {
			return array('ok' => TRUE, 'http' => $http, 'data' => $data, 'error_code' => '', 'error_message' => '', 'raw' => $this->clip($raw));
		}

		$code = isset($data['error']['code']) ? (string) $data['error']['code'] : 'HTTP_'.$http;
		$msg = isset($data['error']['message']) ? (string) $data['error']['message'] : 'Respons tidak dikenal dari WhatsApp API.';
		if (!empty($data['error']['error_data']['details'])) {
			$msg .= ' - '.$data['error']['error_data']['details'];
		}
		$res = $this->err($http, $code, $this->friendly($code, $http, $msg));
		$res['raw'] = $this->clip($raw);
		return $res;
	}

	protected function friendly($code, $http, $msg)
	{
		$map = array(
			'190'    => 'Access Token tidak valid atau kedaluwarsa. Perbarui WA_ACCESS_TOKEN di .env.',
			'102'    => 'Sesi token WhatsApp berakhir. Perbarui WA_ACCESS_TOKEN di .env.',
			'10'     => 'Token tidak punya izin whatsapp_business_messaging.',
			'131030' => 'Nomor tujuan belum terdaftar sebagai penerima uji pada akun WhatsApp Anda (mode pengembangan Meta).',
			'131047' => 'Sudah lewat 24 jam sejak pelanggan terakhir membalas. Gunakan template pesan (WA_USE_TEMPLATE=true).',
			'131026' => 'Pesan tidak dapat dikirim: nomor pelanggan tidak memakai WhatsApp.',
			'131042' => 'Masalah pembayaran pada akun WhatsApp Business (periksa metode pembayaran di Meta).',
			'131056' => 'Terlalu banyak pesan ke nomor yang sama, coba lagi beberapa saat.',
			'130429' => 'Batas kecepatan kirim WhatsApp tercapai, coba lagi nanti.',
			'132000' => 'Jumlah parameter template tidak sesuai dengan template di Meta.',
			'132001' => 'Template tidak ditemukan atau belum disetujui. Periksa WA_TEMPLATE_NAME dan WA_TEMPLATE_LANG.',
			'132012' => 'Format parameter template tidak sesuai dengan template di Meta.',
			'133010' => 'Nomor pengirim belum terdaftar di WhatsApp Cloud API.',
		);
		if (isset($map[$code])) {
			return $map[$code].' [kode '.$code.']';
		}
		if ($http >= 500) {
			return 'Layanan WhatsApp sedang gangguan (HTTP '.$http.'). Coba kirim ulang nanti. '.$msg;
		}
		return $msg.' [kode '.$code.']';
	}

	protected function clip($raw)
	{
		return strlen($raw) > 1500 ? substr($raw, 0, 1500).'...' : $raw;
	}
}
