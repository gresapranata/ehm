<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job_model extends CI_Model {

    private $_table ="list_job";

    public $job_name;

    function rules()
    {
        return[
            ['field' => 'job_name',
            'label' => 'Name',
            'rules' => 'required'],
        ];
    }

    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_list_job" => $id])->row();
    }

    public function save()
    {
        $post = $this->input->post();
        $this->id_list_job = uniqid();
        $this->job_name = $post['job_name'];
        return $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $this->id_list_job = $post['id_list_job'];
        $this->job_name = $post['job_name'];
        return $this->db->update($this->_table, $this, array('id_list_job'=> $post['id_list_job']));
    }


    public function getAll()
    {
        return $this->db->get($this->_table)->result();
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_list_job" => $id));
    }
}