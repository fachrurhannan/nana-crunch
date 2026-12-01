<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {

	public function index()
	{
		$data['title']      = site('name').' - '.site('tagline');
		$data['categories'] = $this->category_model->all_with_count();
		$data['latest']     = $this->product_model->get_all(array('active_only' => 1), 8, 0, 'RANDOM');
		$data['feature']    = $this->product_model->featured();
		$this->render('home/index', $data);
	}
}
