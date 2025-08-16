<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assigment_model extends CI_Model {

    private $_table ="assigment_job";

    private $_table_make_job ="make_job";
    
    private $_table_operator_active ="operator_active";
    
	private $usertbl = "user";

    private $_ehm = "ehm";

    private $_assigmment_job = "assigment_job";

    function rules()
    {
        return[
          ['field' => 'id_equipment',
          'label' => 'Name',
          'rules' => 'required'],
      ];
  }

  public function getAllJoin()
  {
    $this->db->select('*');
    $this->db->join('warehouse', 'warehouse.idwh = make_job.id_warehouse');
    $this->db->join('list_job', 'list_job.id_list_job = make_job.id_job_name');
    $this->db->where('make_job.status', 0);
    $this->db->where('date_usage =', date('d-m-Y'));
    return $this->db->get($this->_table_make_job)->result();
}

public function savedata()
{
    $post = $this->input->post();
    $this->user_id = $post['name_opr'];
    $this->id_equipment = $post['idequipment'];

    $this->db->insert($this->_table_operator_active, $this);
}

public function job_process()
{

    $post = $this->input->post();
    $_idassign = $post['id_assign'];
    $_loader = $post['loader'].uniqid();
    $this->idehm = $_loader;
    $this->nama_operator = $post['name_opr'];
    $this->job_description = $post['job_name'];
    $this->loader = $post['loader'];
    $this->warehouse = $post['warehouse'];
    $this->tanggal = date('Y-m-d H:i:s');
    $this->start_job = date('Y-m-d H:i:s');
    $this->status_aktif = 1;

    $updateEHMAssigment = array(
        'id_ehm' => $_loader,
        'note' => 1
    );

    $this->db->update($this->_assigmment_job, $updateEHMAssigment, array('id_assigment' => $_idassign));
    return $this->db->insert($this->_ehm, $this);
}

public function add(){
    $_post = $this->input->post();
    $dataid = $_post['job_id'];
    $idmakejob = substr($_post['job_id'], 14,13);
    $idlistjob = substr($_post['job_id'], 0,13);

    $data = array(
       'id_assigment' => uniqid(),
       'make_job_id' => $idmakejob,
       'idjob' => $idlistjob,
       'equipment_operator' => $_post['id_equipment'],
   );

    $this->db->insert('assigment_job', $data);

    $dataUpdateStatus = array('status' => 1);

    return $this->db->update($this->_table_make_job, $dataUpdateStatus, array('id_make_job' => $idmakejob));
}

public function delete($id)
{
   return $this->db->delete($this->_table_operator_active, array("user_id" => $id));
}

}