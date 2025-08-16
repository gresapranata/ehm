<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assigment extends CI_Controller {

	private $_table_operator_active ="operator_active";
	private $usertbl = "user";

	public function __construct()
	{
		parent::__construct();
		$this->load->model("equipment_model");
		$this->load->model("assigment_model");
		$this->load->model("operator_model");
	}

	public function index()
	{
		$data = array(
			'judul' => "Assigment",
			'equip' => $this->equipment_model->getAll(),
			'getOperator' => $this->operator_model->getJoin(),
			'getUser' => $this->operator_model->getUserOperator(),
			'assigJob' => $this->assigment_model->getAllJoin()
		);
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('assigment/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function add()
	{
		$makeAssigment = $this->assigment_model;
		if(isset($_POST['btnaddopertor'])){
			    // // get operator teregister
			$post = $this->input->post();
			$user_id = $post['name_opr'];
			$ideqp = $post['idequipment'];
			$getoperator = $this->db->get_where($this->_table_operator_active, array('user_id'=>$user_id));
			$fetch = $getoperator->row();
			$idunitterdaftar = $fetch->id_equipment;
			$operatornotregister = $getoperator->num_rows();

			//     // get operator
			$operator = $this->db->get_where($this->usertbl, array('user_id'=>$user_id));
			$row_operator = $operator->row();

			if($ideqp==1 OR $idunitterdaftar ==1){
				echo $idunit = "91";
			}elseif ($ideqp==2 OR $idunitterdaftar ==2) {
				echo $idunit = "92";
			}else{
				echo $idunit = "93";
			}

			if($idunitterdaftar ==1){
				echo $idunitregistered = "91";
			}elseif ($idunitterdaftar ==2) {
				echo $idunitregistered = "92";
			}else{
				echo $idunitregistered = "93";
			}

			if ($operatornotregister == 0) {
				$makeAssigment->savedata();
				redirect(base_url().'assigment');
			}else{
				if ($ideqp == $idunitterdaftar) {
					$newdata = array(
						'name'  => $row_operator->name,
						'text' => 'sudah terdaftar di unit',
						'unit' => $idunit
					);

					$this->session->set_flashdata('foperator', implode(' ', $newdata));
					redirect(base_url().'assigment');
				}else{
					$newdataunitlain = array(
						'name'  => $row_operator->name,
						'text' => 'masih terdaftar di unit',
						'unit' => $idunitregistered,
						'text2' => 'silahkan dihapus dulu data operator pada unit',
						'unit2' => $idunitregistered
					);
					$this->session->set_flashdata('foperator', implode(' ', $newdataunitlain));
					redirect(base_url().'assigment');
				}
			}
		}
		$data['judul']="Assigment Operator";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('assigment');
		$this->load->view('templates/footer.php');
	}

	public function addassigment()
	{
		$assigmentJob = $this->assigment_model;
		$validation = $this->form_validation;
		$validation->set_rules($assigmentJob->rules());
		if($validation->run()){
			$assigmentJob->add();
			$this->session->set_flashdata('flash', 'ditugaskan');
			redirect(base_url().'assigment');
		}
		$data['judul']="Assigment Job";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('assigment');
		$this->load->view('templates/footer.php');
	}

	public function startjob()
	{
		$assigmentJob = $this->assigment_model;
		if(isset($_POST['btnstart'])){
			$assigmentJob->job_process();
			$this->session->set_flashdata('fstartjob', 'operator berhasil dijalankkan');
			redirect(base_url().'assigment');
		}
		$data['judul']="Start Job";
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/sidebar.php');
		$this->load->view('assigment');
		$this->load->view('templates/footer.php');
	}

	public function delete($id=null)
	{
		if(!isset($id)) show_404();
		if($this->assigment_model->delete($id)){
			redirect(base_url().'assigment');
		}
	}
}