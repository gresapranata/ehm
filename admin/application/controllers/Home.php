<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
class Home extends Ci_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("home_model");
		if (!$this->session->userdata('logged_in')) {
    	//Belum login, redirect ke halaman login
			redirect(base_url('authentication'));
		}
	}

	public function index()
	{
		$data = array(
			'judul' => 'Home',
			'operator' => $this->home_model->getOperatorAktif(1),
			'ikonOperatorAktif' => $this->home_model->getDataOperatorUntukIkon(),
			'countUser' => $this->home_model->countUser(),
			'countEHM' => $this->home_model->countEHM(),
			'countAssigment' => $this->home_model->countAssigment(),
			'countListJob' => $this->home_model->countListJob(),
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('home/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function editAutoEhm($id=null)
	{
		if(!isset($id)) show_404();
		if($this->home_model->updateAuto($id)){
			$this->session->set_flashdata('flash', 'distop');
			redirect(base_url().'home');
		}

	}

	public function editManualEhm()
	{
		$operator = $this->home_model;
		$validation = $this->form_validation;
		$validation->set_rules($operator->rules());
		if($validation->run()){
			$operator->update();
			$this->session->set_flashdata('flash', 'distop');
			redirect(base_url().'home');
		}
	}
}