<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('laporan.view');
	}

	public function index()
	{
		$dari   = (string) $this->input->get('dari');
		$sampai = (string) $this->input->get('sampai');

		if (!$this->valid_date($dari)) {
			$dari = date('Y-m-d', strtotime('-29 days'));
		}
		if (!$this->valid_date($sampai)) {
			$sampai = date('Y-m-d');
		}
		if ($dari > $sampai) {
			$tmp = $dari;
			$dari = $sampai;
			$sampai = $tmp;
		}

		$start = $dari.' 00:00:00';
		$end   = $sampai.' 23:59:59';

		$summary = $this->db->query(
			'SELECT COUNT(*) AS orders,
			        COALESCE(SUM(items_total), 0) AS items_total,
			        COALESCE(SUM(base_fee), 0) AS base_fee,
			        COALESCE(SUM(delivery_fee), 0) AS delivery_fee,
			        COALESCE(SUM(discount), 0) AS discount,
			        COALESCE(SUM(total), 0) AS total
			 FROM orders
			 WHERE created_at BETWEEN ? AND ? AND status <> ?',
			array($start, $end, 'batal')
		)->row();

		$hpp_row = $this->db->query(
			'SELECT COALESCE(SUM(oi.qty * oi.cost), 0) AS hpp
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?',
			array($start, $end, 'batal')
		)->row();

		$omzet_kotor    = (int) $summary->items_total + (int) $summary->base_fee + (int) $summary->delivery_fee;
		$total_hpp      = (int) $hpp_row->hpp;
		$total_diskon   = (int) $summary->discount;
		$pendapatan     = $omzet_kotor - $total_diskon;
		$laba_kotor     = $pendapatan - $total_hpp;
		$margin         = $pendapatan > 0 ? round($laba_kotor / $pendapatan * 100, 1) : 0;

		$trend_start = date('Y-m-d', strtotime($sampai.' -29 days'));
		$trend_rows = $this->db->query(
			'SELECT DATE(o.created_at) AS tanggal,
			        COUNT(*) AS orders,
			        COALESCE(SUM(o.total), 0) AS omzet,
			        COALESCE(SUM(line.hpp), 0) AS hpp
			 FROM orders o
			 LEFT JOIN (
			   SELECT order_id, SUM(qty * cost) AS hpp
			   FROM order_items
			   GROUP BY order_id
			 ) line ON line.order_id = o.id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY DATE(o.created_at)
			 ORDER BY tanggal ASC',
			array($trend_start.' 00:00:00', $sampai.' 23:59:59', 'batal')
		)->result();

		$by_date = array();
		foreach ($trend_rows as $row) {
			$by_date[$row->tanggal] = $row;
		}

		$trend_labels = array();
		$trend_omzet = array();
		$trend_hpp = array();
		$trend_orders = array();
		$cursor = strtotime($trend_start);
		$last = strtotime($sampai);
		while ($cursor <= $last) {
			$key = date('Y-m-d', $cursor);
			$trend_labels[] = date('d M', $cursor);
			$trend_omzet[] = isset($by_date[$key]) ? (int) $by_date[$key]->omzet : 0;
			$trend_hpp[] = isset($by_date[$key]) ? (int) $by_date[$key]->hpp : 0;
			$trend_orders[] = isset($by_date[$key]) ? (int) $by_date[$key]->orders : 0;
			$cursor = strtotime('+1 day', $cursor);
		}

		$top_products = $this->db->query(
			'SELECT COALESCE(p.sku, CONCAT("ID-", oi.product_id)) AS sku,
			        COALESCE(p.name, oi.product_name) AS name,
			        SUM(oi.qty) AS qty,
			        SUM(oi.subtotal) AS revenue,
			        SUM(oi.qty * oi.cost) AS hpp
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN products p ON p.id = oi.product_id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY oi.product_id, oi.product_name
			 ORDER BY qty DESC, revenue DESC
			 LIMIT 10',
			array($start, $end, 'batal')
		)->result();

		$category_rows = $this->db->query(
			'SELECT COALESCE(c.name, "Lainnya") AS name,
			        SUM(oi.subtotal) AS revenue
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN products p ON p.id = oi.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY COALESCE(c.name, "Lainnya")
			 ORDER BY revenue DESC
			 LIMIT 8',
			array($start, $end, 'batal')
		)->result();

		$category_labels = array();
		$category_values = array();
		foreach ($category_rows as $category) {
			$category_labels[] = $category->name;
			$category_values[] = (int) $category->revenue;
		}

		$data = array(
			'title'       => 'Laporan & Analitik - '.site('name'),
			'dari'        => $dari,
			'sampai'      => $sampai,
			'orders'      => (int) $summary->orders,
			'omzet_kotor' => $omzet_kotor,
			'total_hpp'   => $total_hpp,
			'total_diskon'=> $total_diskon,
			'pendapatan'  => $pendapatan,
			'laba_kotor'  => $laba_kotor,
			'margin'      => $margin,
			'trend_labels'=> $trend_labels,
			'trend_omzet' => $trend_omzet,
			'trend_hpp'   => $trend_hpp,
			'trend_orders'=> $trend_orders,
			'top_products'=> $top_products,
			'category_labels' => $category_labels,
			'category_values' => $category_values,
		);

		$this->load->view('laporan/index', $data);
	}

	protected function valid_date($value)
	{
		return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value)
			&& date('Y-m-d', strtotime((string) $value)) === (string) $value;
	}
}
