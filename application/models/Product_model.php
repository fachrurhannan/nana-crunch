<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

	/**
	 * Filter: q, category_id, active_only, in_stock
	 */
	protected function apply($f)
	{
		if (!empty($f['active_only'])) {
			$this->db->where('p.is_active', 1);
		}
		if (!empty($f['in_stock'])) {
			$this->db->where('p.stock >', 0);
		}
		if (!empty($f['category_id'])) {
			$this->db->where('p.category_id', (int) $f['category_id']);
		}
		if (!empty($f['q'])) {
			$this->db->group_start()
				->like('p.name', $f['q'])
				->or_like('p.sku', $f['q'])
				->or_like('p.description', $f['q'])
				->group_end();
		}
	}

	public function get_all($f = array(), $limit = 12, $offset = 0, $order = 'p.id DESC')
	{
		$this->apply($f);
		$this->db->select('p.*, c.name AS category_name, c.icon AS category_icon')
			->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left')
			->limit($limit, $offset);
		if ($order === 'RANDOM') {
			$this->db->order_by('p.id', 'RANDOM');
		} else {
			$this->db->order_by($order);
		}
		return $this->db->get()->result();
	}

	/** Produk unggulan untuk banner: hoodie aktif & tersedia termahal; jika tidak ada, produk termahal. */
	public function featured()
	{
		$row = $this->db->select('p.*')->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left')
			->where('p.is_active', 1)->where('p.stock >', 0)
			->like('c.name', 'Hoodie')
			->order_by('p.price', 'DESC')->limit(1)->get()->row();
		if ($row) {
			return $row;
		}
		return $this->db->where('is_active', 1)->where('stock >', 0)
			->order_by('price', 'DESC')->limit(1)->get('products')->row();
	}

	public function count_all($f = array())
	{
		$this->apply($f);
		return $this->db->from('products p')->count_all_results();
	}

	public function find($id)
	{
		return $this->db->select('p.*, c.name AS category_name, c.icon AS category_icon')
			->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left')
			->where('p.id', (int) $id)
			->get()->row();
	}

	/** Ambil banyak produk sekaligus, hasil di-index berdasarkan id. */
	public function get_many($ids)
	{
		if (empty($ids)) {
			return array();
		}
		$rows = $this->db->where_in('id', array_map('intval', $ids))->get('products')->result();
		$out = array();
		foreach ($rows as $r) {
			$out[$r->id] = $r;
		}
		return $out;
	}

	public function related($category_id, $exclude_id, $limit = 4)
	{
		return $this->get_all(array('active_only' => 1, 'category_id' => $category_id), $limit, 0, 'RANDOM');
	}

	public function low_stock($threshold = 5, $limit = 8)
	{
		return $this->db->where('stock <=', (int) $threshold)
			->order_by('stock', 'ASC')->limit($limit)
			->get('products')->result();
	}

	/** Stok per ukuran satu produk: array('S' => 4, 'M' => 0, ...) sesuai urutan size_list(). */
	public function sizes($product_id)
	{
		$all = $this->sizes_for_many(array($product_id));
		return isset($all[(int) $product_id]) ? $all[(int) $product_id] : array();
	}

	/** Stok per ukuran banyak produk: array(product_id => array(size => stock)). */
	public function sizes_for_many($ids)
	{
		$ids = array_values(array_unique(array_map('intval', (array) $ids)));
		if (empty($ids)) {
			return array();
		}
		$rows = $this->db->where_in('product_id', $ids)->get('product_sizes')->result();
		$raw = array();
		foreach ($rows as $r) {
			$raw[(int) $r->product_id][$r->size] = (int) $r->stock;
		}
		$out = array();
		foreach ($raw as $pid => $map) {
			foreach (size_list() as $sz) {
				if (isset($map[$sz])) {
					$out[$pid][$sz] = $map[$sz];
				}
			}
		}
		return $out;
	}

	/** Stok satu ukuran (0 jika ukuran tidak ada). */
	public function size_stock($product_id, $size)
	{
		$row = $this->db->select('stock')
			->where('product_id', (int) $product_id)->where('size', $size)
			->get('product_sizes')->row();
		return $row ? (int) $row->stock : 0;
	}

	/**
	 * Simpan stok semua ukuran lalu hitung ulang products.stock.
	 * $stocks: array('S' => 5, 'M' => 3, ...); ukuran yang tidak diisi dianggap 0.
	 */
	public function save_sizes($product_id, $stocks)
	{
		$product_id = (int) $product_id;
		$total = 0;
		foreach (size_list() as $sz) {
			$qty = isset($stocks[$sz]) ? max(0, (int) $stocks[$sz]) : 0;
			$total += $qty;
			$exists = $this->db->where('product_id', $product_id)->where('size', $sz)->count_all_results('product_sizes') > 0;
			if ($exists) {
				$this->db->where('product_id', $product_id)->where('size', $sz)->update('product_sizes', array('stock' => $qty));
			} else {
				$this->db->insert('product_sizes', array('product_id' => $product_id, 'size' => $sz, 'stock' => $qty));
			}
		}
		$this->db->where('id', $product_id)->update('products', array('stock' => $total));
		return $total;
	}

	public function insert($data)
	{
		if (!isset($data['cost'])) {
			$data['cost'] = round((float) (isset($data['price']) ? $data['price'] : 0) * 0.6);
		}
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('products', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('products', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('products');
	}
}
