<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserData extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("user_data_model");
	}

	public function index()
	{
		$data = array(
			'judul' => "User Data",
			'user' => $this->user_data_model->getAll()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('user/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function formAdd()
	{
		$data['judul']="Add User Data";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('user/add.php');
		$this->load->view('templates/footer.php');
	}

	public function add()
	{
		$user_data = $this->user_data_model;
		$validation = $this->form_validation;
		$validation->set_rules($user_data->rules());
		if($validation->run()){
			$user_data->save();
			$this->session->set_flashdata('flash', 'disimpan');
			redirect(base_url().'userdata');
		}
		$data['judul']="Add User Data";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('user/add.php');
		$this->load->view('templates/footer.php');
	}

	public function edit($id=null)
	{
		if (!isset($id)) redirect('user_data');

		$user_data = $this->user_data_model;
		$validation = $this->form_validation;
		$validation->set_rules($user_data->rules());
		if($validation->run()){
			$user_data->update();
			$this->session->set_flashdata('flash', 'diubah');
			redirect(base_url().'userdata');
		}

		$data = array(
			'judul' => "Edit User Data",
			'user' => $user_data->getById($id)
		);

		if (!$data["user"]) show_404();

		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('user/edit.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function delete($id=null)
	{
		if(!isset($id)) show_404();
		if($this->user_data_model->delete($id)){
			redirect(base_url().'userdata');
		}
	}

	public function reset($id=null)
	{
		if(!isset($id)) show_404();
		if($this->user_data_model->reset_model($id)){
			$this->session->set_flashdata('flash', 'direset');
			redirect(base_url().'userdata');
		}
	}
}
?>