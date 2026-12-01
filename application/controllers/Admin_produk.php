<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_produk extends Admin_Controller {

	protected $per_page = 20;

	public function index()
	{
		$filters = array(
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'category_id' => (int) $this->input->get('kategori'),
		);
		$total  = $this->product_model->count_all($filters);
		$page   = min($this->current_page(), max(1, (int) ceil($total / $this->per_page)));
		$offset = ($page - 1) * $this->per_page;

		$data['title']      = 'Kelola Produk';
		$data['products']   = $this->product_model->get_all($filters, $this->per_page, $offset);
		$data['sizes']      = $this->product_model->sizes_for_many(array_map(function ($p) { return $p->id; }, $data['products']));
		$data['filters']    = $filters;
		$data['categories'] = $this->category_model->all();
		$data['pagination'] = $this->paginate(site_url('admin/produk'), $total, $this->per_page);
		$this->render_admin('admin/produk/index', $data);
	}

	public function tambah()
	{
		$this->form(NULL);
	}

	public function edit($id = 0)
	{
		$product = $this->product_model->find($id);
		if (!$product) {
			show_404();
		}
		$this->form($product);
	}

	protected function form($product)
	{
		$this->form_validation->set_rules('name', 'Nama produk', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('unit', 'Satuan', 'trim|required|max_length[30]');
		$this->form_validation->set_rules('category_id', 'Kategori', 'trim|required|integer');
		$this->form_validation->set_rules('price', 'Harga', 'trim|required|is_natural_no_zero|less_than[100000000]');
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim');

		$upload_error = NULL;
		if ($this->input->method() === 'post' && $this->form_validation->run()) {
			$image = $product ? $product->image : NULL;

			if (!empty($_FILES['image']['name'])) {
				if (!is_dir(FCPATH.'uploads/products/')) {
					@mkdir(FCPATH.'uploads/products/', 0755, TRUE);
				}
				$this->load->library('upload', array(
					'upload_path'   => FCPATH.'uploads/products/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'max_size'      => 2048,
					'encrypt_name'  => TRUE,
				));
				if ($this->upload->do_upload('image')) {
					$this->delete_uploaded_image($image);
					$image = 'uploads/products/'.$this->upload->data('file_name');
				} else {
					$upload_error = strip_tags($this->upload->display_errors('', ''));
				}
			}

			if ($upload_error === NULL) {
				$size_stocks = array();
				$posted = $this->input->post('sizes');
				foreach (size_list() as $sz) {
					$size_stocks[$sz] = (is_array($posted) && isset($posted[$sz])) ? max(0, (int) $posted[$sz]) : 0;
				}
				$row = array(
					'category_id' => (int) $this->input->post('category_id'),
					'name'        => $this->input->post('name', TRUE),
					'unit'        => $this->input->post('unit', TRUE),
					'description' => $this->input->post('description', TRUE),
					'price'       => (int) $this->input->post('price'),
					'stock'       => array_sum($size_stocks),
					'is_active'   => $this->input->post('is_active') ? 1 : 0,
					'image'       => $image,
				);
				if ($product) {
					$this->product_model->update($product->id, $row);
					$this->product_model->save_sizes($product->id, $size_stocks);
					$this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
				} else {
					$new_id = $this->product_model->insert($row);
					$this->product_model->save_sizes($new_id, $size_stocks);
					$this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
				}
				redirect('admin/produk');
			}
		}

		$data['title']        = $product ? 'Edit Produk' : 'Tambah Produk';
		$data['product']      = $product;
		$data['sizes']        = $product ? $this->product_model->sizes($product->id) : array();
		$data['categories']   = $this->category_model->all();
		$data['upload_error'] = $upload_error;
		$this->render_admin('admin/produk/form', $data);
	}

	/** Ubah harga satu menu langsung dari daftar kelola menu. */
	public function harga($id = 0)
	{
		if ($this->input->method() === 'post') {
			$product = $this->product_model->find($id);
			$price = trim((string) $this->input->post('price'));
			if (!$product) {
				$this->session->set_flashdata('error', 'Menu tidak ditemukan.');
			} elseif (!ctype_digit($price) || (int) $price < 1 || (int) $price >= 100000000) {
				$this->session->set_flashdata('error', 'Harga harus berupa angka bulat lebih dari 0.');
			} else {
				$this->product_model->update($product->id, array('price' => (int) $price));
				$this->session->set_flashdata('success', 'Harga \"'.$product->name.'\" diubah menjadi '.rupiah((int) $price).'.');
			}
		}
		$back = $this->input->server('HTTP_REFERER');
		if ($back && strpos($back, site_url('admin/produk')) === 0) {
			redirect($back);
		}
		redirect('admin/produk');
	}

	public function hapus($id = 0)
	{
		if ($this->input->method() === 'post') {
			$product = $this->product_model->find($id);
			if ($product) {
				$used = $this->db->where('product_id', (int) $product->id)->count_all_results('order_items');
				if ($used > 0) {
					// Produk yang pernah terjual tidak boleh dihapus (menjaga riwayat transaksi); cukup dinonaktifkan.
					$this->product_model->update($product->id, array('is_active' => 0));
					$this->session->set_flashdata('success', 'Produk \"'.$product->name.'\" sudah pernah terjual, jadi dinonaktifkan (tidak dihapus) agar riwayat transaksi tetap utuh.');
				} else {
					$this->delete_uploaded_image($product->image);
					$this->product_model->delete($product->id);
					$this->session->set_flashdata('success', 'Produk \"'.$product->name.'\" dihapus.');
				}
			}
		}
		redirect('admin/produk');
	}

	/** Hapus file hanya jika berasal dari unggahan admin (uploads/products/), bukan foto bawaan. */
	protected function delete_uploaded_image($image)
	{
		$image = (string) $image;
		if ($image === '') {
			return;
		}
		$file = strpos($image, 'uploads/') === 0 ? $image : 'uploads/products/'.$image;
		if (strpos($file, 'uploads/products/') !== 0 || strpos($file, '..') !== FALSE) {
			return;
		}
		if (is_file(FCPATH.$file)) {
			@unlink(FCPATH.$file);
		}
	}
}
