<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipment_model extends CI_Model {

    private $_table ="equipment";

    public function getAll()
    {
        return $this->db->get($this->_table)->result();
    }

    function rules()
    {
        return[
            ['field' => 'name',
            'label' => 'Name',
            'rules' => 'required'],

            // ['field' => 'status',
            // 'label' => 'Status',
            // 'rules' => 'required']
        ];
    }

    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["idequipment" => $id])->row();
    }

    public function save()
    {
        $post = $this->input->post();
        $this->name = $post['name'];
        $this->status = "Ready";
        return $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $this->idequipment = $post['idequipment'];
        $this->name = $post['name'];
        $this->status = $post['status'];
        return $this->db->update($this->_table, $this, array('idequipment'=> $post['idequipment']));
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("idequipment" => $id));
    }
}