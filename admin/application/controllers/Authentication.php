<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Authentication extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("user_data_model");
	}

	public function index(){
		$data = array(
			'judul' => "Login Page");
		$this->load->view('template_auth/header.php', $data);
		$this->load->view('authentication/index.php');
		$this->load->view('template_auth/footer.php');
	}

	public function login(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->user_data_model->get_user_by_username($username);

		if($user && password_verify($password, $user->password)){
			// login success
			if ($user->role_access == "Operator") {
				$this->session->set_flashdata('info_log_in', 'Your account does not have access, please contact administration!');
				redirect(base_url().'authentication');
			}else{
				$this->session->set_userdata('logged_in',true);
				$this->session->set_userdata('username',$user->username);
				$this->session->set_userdata('role',$user->role_access);
				$this->session->set_userdata('name',$user->name);
				$this->session->set_flashdata('success_log_in', 'Login successfully');
				redirect(base_url().'authentication');
			}
		}else{
			// login gagal
			$this->session->set_flashdata('error_log_in', 'Incorrect username or password!');
			$this->session->set_userdata('fillauto',$user->username);
			redirect(base_url().'authentication');
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url('authentication'));
	}

	public function dummyRegistration()
	{
		$data = array(
			'username' => 'pic',
			'name' => 'PIC Operasional',
			'password' => password_hash(123456, PASSWORD_DEFAULT),
			'role_access' => 'PIC'
		);
		$this->db->insert('user', $data);
	}
}
?>