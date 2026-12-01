<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller {

	protected $per_page = 24;

	public function index()
	{
		$filters = array(
			'active_only' => 1,
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'category_id' => (int) $this->input->get('kategori'),
		);
		$sort_options = array(
			'terbaru'  => 'p.id DESC',
			'termurah' => 'p.price ASC',
			'termahal' => 'p.price DESC',
			'nama'     => 'p.name ASC',
		);
		$sort = $this->input->get('urut');
		if (!isset($sort_options[$sort])) {
			$sort = 'terbaru';
		}

		$total  = $this->product_model->count_all($filters);
		$page   = min($this->current_page(), max(1, (int) ceil($total / $this->per_page)));
		$offset = ($page - 1) * $this->per_page;

		$data['title']       = 'Katalog - '.site('name');
		$data['products']    = $this->product_model->get_all($filters, $this->per_page, $offset, $sort_options[$sort]);
		$data['total']       = $total;
		$data['filters']     = $filters;
		$data['sort']        = $sort;
		$data['categories']  = $this->category_model->all_with_count();
		$data['pagination']  = $this->paginate(site_url('produk'), $total, $this->per_page);
		$this->render('produk/index', $data);
	}

	public function detail($id = 0)
	{
		$product = $this->product_model->find($id);
		if (!$product || !$product->is_active) {
			show_404();
		}
		$data['title']   = $product->name.' - '.site('name');
		$data['product'] = $product;
		$data['sizes']   = $this->product_model->sizes($product->id);
		$data['related'] = $product->category_id
			? $this->product_model->related($product->category_id, $product->id, 5)
			: array();
		// buang produk yang sedang dilihat dari daftar terkait
		$data['related'] = array_slice(array_filter($data['related'], function ($p) use ($product) {
			return $p->id != $product->id;
		}), 0, 4);
		$this->render('produk/detail', $data);
	}
}
