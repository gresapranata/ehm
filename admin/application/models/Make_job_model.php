<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Make_Job_model extends CI_Model {

    private $_table ="make_job";

    public $id_job_name;
    public $duration;
    public $id_warehouse;
    public $date_usage;
    public $time_usage;
    public $status;

    function rules()
    {
        return[
            ['field' => 'id_job_name',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'duration',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'id_warehouse',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'date_usage',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'time_usage',
            'label' => 'Name',
            'rules' => 'required'],
        ];
    }

    // public function getById($id)
    // {
    //     return $this->db->get_where($this->_table, ["id_list_job" => $id])->row();
    // }

    public function save()
    {
        $post = $this->input->post();
        $this->id_make_job = uniqid();
        $this->id_job_name = $post['id_job_name'];
        $this->duration = $post['duration'];
        $this->id_warehouse = $post['id_warehouse'];
        $this->date_usage = date('d-m-Y', strtotime($post['date_usage']));
        $this->time_usage = $post['time_usage'].':'.date('s');
        $this->status = 0;
        return $this->db->insert($this->_table, $this);
    }

    public function getAll()
    {
        $this->db->select('*');
        $this->db->join('warehouse', 'warehouse.idwh = make_job.id_warehouse');
        $this->db->join('list_job', 'list_job.id_list_job = make_job.id_job_name');
        $this->db->order_by('id_make_job', 'DESC');
        return $this->db->get($this->_table)->result();
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_make_job" => $id));
    }
}