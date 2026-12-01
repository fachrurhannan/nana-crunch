<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

	public function all()
	{
		return $this->db->order_by('name', 'ASC')->get('categories')->result();
	}

	/** Semua kategori + jumlah produk aktif. */
	public function all_with_count()
	{
		return $this->db->select('c.*, COUNT(p.id) AS total_produk', FALSE)
			->from('categories c')
			->join('products p', 'p.category_id = c.id AND p.is_active = 1', 'left')
			->group_by('c.id')
			->order_by('c.name', 'ASC')
			->get()->result();
	}

	public function find($id)
	{
		return $this->db->get_where('categories', array('id' => (int) $id))->row();
	}

	public function insert($data)
	{
		$this->db->insert('categories', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('categories', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('categories');
	}

	public function count_products($id)
	{
		return $this->db->where('category_id', (int) $id)->count_all_results('products');
	}
}
