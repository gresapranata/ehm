<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
class Home extends Ci_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("home_model");
	}

	public function index()
	{
		$data = array(
			'judul' => 'Home',
			'operator' => $this->home_model->getOperatorAktif(1),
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
	// 	$opertorAuto = $this->home_model;
	// 	if($validation->run()){
	// 		$opertorAuto->updateAuto();
	// 		$this->session->set_flashdata('flash', 'distop');
	// 		redirect(base_url().'home');
	// 	}
	// }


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

	// public function formAdd()
	// {
	// 	$data = array(
	// 		'judul' => 'Add',
	// 		'kategori' => $this->kategori_model->getAll(),
	// 		'satuan' => $this->satuan_model->getAll(),
	// 		'supplier' => $this->supplier_model->getAll()
	// 	);
	// 	$this->load->view('templates/header.php', $data);
	// 	$this->load->view('templates/sidebar.php');
	// 	$this->load->view('barang/add.php', $data);
	// 	$this->load->view('templates/footer.php');
	// }

	// public function add()
	// {
	// 	$barang = $this->barang_model;
	// 	$validation = $this->form_validation;
	// 	$validation->set_rules($barang->rules());
	// 	if($validation->run()){
	// 		$barang->save();
	// 		$this->session->set_flashdata('flash', 'disimpan');
	// 		redirect(base_url().'barang');
	// 	}
	// 	$data['judul']="Tambah Data";
	// 	$this->load->view('templates/header.php', $data);
	// 	$this->load->view('templates/sidebar.php');
	// 	$this->load->view('barang/add.php');
	// 	$this->load->view('templates/footer.php');
	// }

	// public function delete($id=null)
	// {
	// 	if(!isset($id)) show_404();
	// 	if($this->barang_model->delete($id)){
	// 		redirect(base_url().'barang');
	// 	}
	// }
}