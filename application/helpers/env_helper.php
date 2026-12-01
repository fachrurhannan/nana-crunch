<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pembaca file .env sederhana (KEY=VALUE) dari folder utama proyek.
 * Nilai rahasia seperti Access Token hanya hidup di .env, tidak pernah di kode atau database.
 */
if (!function_exists('env')) {
	function env($key, $default = '')
	{
		static $vars = NULL;
		if ($vars === NULL) {
			$vars = array();
			$file = FCPATH.'.env';
			if (is_file($file) && is_readable($file)) {
				foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
					$line = trim($line);
					if ($line === '' || $line[0] === '#' || strpos($line, '=') === FALSE) {
						continue;
					}
					list($k, $v) = explode('=', $line, 2);
					$v = trim($v);
					if (strlen($v) >= 2 && ($v[0] === '"' || $v[0] === "'") && substr($v, -1) === $v[0]) {
						$v = substr($v, 1, -1);
					} elseif (($pos = strpos($v, ' #')) !== FALSE) {
						$v = rtrim(substr($v, 0, $pos));
					}
					$vars[trim($k)] = $v;
				}
			}
		}
		if (isset($vars[$key]) && $vars[$key] !== '') {
			return $vars[$key];
		}
		$sys = getenv($key);
		return ($sys !== FALSE && $sys !== '') ? $sys : $default;
	}
}

if (!function_exists('env_bool')) {
	function env_bool($key, $default = FALSE)
	{
		$v = strtolower((string) env($key, $default ? 'true' : 'false'));
		return in_array($v, array('1', 'true', 'yes', 'on'), TRUE);
	}
}
