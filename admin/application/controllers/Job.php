<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("job_model");
	}

	public function index()
	{
		$data = array(
			'judul' => "Job Description",
			'job' => $this->job_model->getAll()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('job/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function formAdd()
	{
		$data['judul']="Add Job";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('job/add.php');
		$this->load->view('templates/footer.php');
	}

	public function add()
	{
		$job = $this->job_model;
		$validation = $this->form_validation;
		$validation->set_rules($job->rules());
		if($validation->run()){
			$job->save();
			$this->session->set_flashdata('flash', 'disimpan');
			redirect(base_url().'job');
		}
		$data['judul']="Add Job";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('job/add.php');
		$this->load->view('templates/footer.php');
	}

	public function edit($id=null)
	{
		if (!isset($id)) redirect('job');

		$job = $this->job_model;
		$validation = $this->form_validation;
		$validation->set_rules($job->rules());
		if($validation->run()){
			$job->update();
			$this->session->set_flashdata('flash', 'diubah');
			redirect(base_url().'job');
		}

		$data = array(
			'judul' => "Edit Data",
			'job' => $job->getById($id)
		);

		if (!$data["job"]) show_404();

		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('job/edit.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function delete($id=null)
	{
		if(!isset($id)) show_404();
		if($this->job_model->delete($id)){
			redirect(base_url().'job');
		}
	}
}