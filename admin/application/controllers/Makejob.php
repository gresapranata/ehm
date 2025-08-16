<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MakeJob extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("make_job_model");
		$this->load->model("job_model");
		$this->load->model("warehouse_model");
		$this->load->model("equipment_model");
	}

	public function index()
	{
		$data = array(
			'judul' => "Make Job",
			'make_job' => $this->make_job_model->getAll()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('makejob/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function formAdd()
	{
		$data = array(
			'judul' => "Add Make Job",
			'job' => $this->job_model->getAll(),
			'wh' => $this->warehouse_model->getAll(),
			'equipment' => $this->equipment_model->getAll()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('makejob/add.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function add()
	{
		$makejob = $this->make_job_model;
		$validation = $this->form_validation;
		$validation->set_rules($makejob->rules());
		if($validation->run()){
			$makejob->save();
			$this->session->set_flashdata('flash', 'disimpan');
			redirect(base_url().'makejob');
		}
		$data['judul']="Make Job";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('makejob/add.php');
		$this->load->view('templates/footer.php');
	}

	// public function edit($id=null)
	// {
	// 	if (!isset($id)) redirect('job');

	// 	$job = $this->job_model;
	// 	$validation = $this->form_validation;
	// 	$validation->set_rules($job->rules());
	// 	if($validation->run()){
	// 		$job->update();
	// 		$this->session->set_flashdata('flash', 'diubah');
	// 		redirect(base_url().'job');
	// 	}

	// 	$data = array(
	// 		'judul' => "Edit Data",
	// 		'job' => $job->getById($id)
	// 	);

	// 	if (!$data["job"]) show_404();

	// 	$this->load->view('templates/header.php', $data);
	// 	$this->load->view('templates/sidebar.php');
	// 	$this->load->view('job/edit.php', $data);
	// 	$this->load->view('templates/footer.php');
	// }

	public function delete($id=null)
	{
		if(!isset($id)) show_404();
		if($this->make_job_model->delete($id)){
			redirect(base_url().'makejob');
		}
	}
}