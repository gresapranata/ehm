<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Operator_model extends CI_Model {

    private $_table ="operator_active";
    private $_tbl_user = "user";

    public function getJoin(){
        $this->db->join('assigment_job', 'assigment_job.equipment_operator = operator_active.id_equipment');
        return $this->db->get($this->_table)->result();
    }

     public function getUserOperator(){
        $where = "role_access = 'Operator'";
        $this->db->where($where);
        $this->db->order_by('name', 'ASC');
        return $this->db->get($this->_tbl_user)->result();
    }
}