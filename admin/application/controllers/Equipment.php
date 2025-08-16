<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipment extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("equipment_model");
	}

	public function index()
	{
		$data = array(
			'judul' => "Data Equipment",
			'equipment' => $this->equipment_model->getAll()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('equipment/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function formAdd()
	{
		$data['judul']="Add Equipment";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('equipment/add.php');
		$this->load->view('templates/footer.php');
	}

	public function add()
	{
		$equipment = $this->equipment_model;
		$validation = $this->form_validation;
		$validation->set_rules($equipment->rules());
		if($validation->run()){
			$equipment->save();
			$this->session->set_flashdata('flash', 'disimpan');
			redirect(base_url().'equipment');
		}
		$data['judul']="Add Equipment";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('equipment/add.php');
		$this->load->view('templates/footer.php');
	}

	public function edit($id=null)
	{
		if (!isset($id)) redirect('equipment');

		$equipment = $this->equipment_model;
		$validation = $this->form_validation;
		$validation->set_rules($equipment->rules());
		if($validation->run()){
			$equipment->update();
			$this->session->set_flashdata('flash', 'diubah');
			redirect(base_url().'equipment');
		}

		$data = array(
			'judul' => "Edit Data",
			'equipment' => $equipment->getById($id)
		);

		if (!$data["equipment"]) show_404();

		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('equipment/edit.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function delete($id=null)
	{
		if(!isset($id)) show_404();
		if($this->equipment_model->delete($id)){
			redirect(base_url().'equipment');
		}
	}
}