<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_kategori extends Admin_Controller {

	public function index()
	{
		$this->form_validation->set_rules('name', 'Nama kategori', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('icon', 'Ikon', 'trim|max_length[50]');

		if ($this->input->method() === 'post' && $this->form_validation->run()) {
			$this->category_model->insert(array(
				'name' => $this->input->post('name', TRUE),
				'icon' => $this->icon_value(),
			));
			$this->session->set_flashdata('success', 'Kategori ditambahkan.');
			redirect('admin/kategori');
		}

		$data['title']      = 'Kategori Produk';
		$data['categories'] = $this->category_model->all_with_count();
		$this->render_admin('admin/kategori/index', $data);
	}

	public function edit($id = 0)
	{
		$cat = $this->category_model->find($id);
		if (!$cat) {
			show_404();
		}
		$this->form_validation->set_rules('name', 'Nama kategori', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('icon', 'Ikon', 'trim|max_length[50]');

		if ($this->input->method() === 'post' && $this->form_validation->run()) {
			$this->category_model->update($cat->id, array(
				'name' => $this->input->post('name', TRUE),
				'icon' => $this->icon_value(),
			));
			$this->session->set_flashdata('success', 'Kategori diperbarui.');
			redirect('admin/kategori');
		}

		$data['title'] = 'Edit Kategori';
		$data['cat']   = $cat;
		$this->render_admin('admin/kategori/edit', $data);
	}

	public function hapus($id = 0)
	{
		if ($this->input->method() === 'post') {
			$cat = $this->category_model->find($id);
			if ($cat) {
				if ($this->category_model->count_products($cat->id) > 0) {
					$this->session->set_flashdata('error', 'Kategori masih memiliki produk. Pindahkan atau hapus produknya terlebih dahulu.');
				} else {
					$this->category_model->delete($cat->id);
					$this->session->set_flashdata('success', 'Kategori dihapus.');
				}
			}
		}
		redirect('admin/kategori');
	}

	/** Pastikan ikon hanya berformat "bi-xxxx" (Bootstrap Icons). */
	protected function icon_value()
	{
		$icon = trim((string) $this->input->post('icon', TRUE));
		return preg_match('/^bi-[a-z0-9-]+$/', $icon) ? $icon : 'bi-fire';
	}
}
