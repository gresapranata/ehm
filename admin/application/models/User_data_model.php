<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_data_model extends CI_Model {

    private $_table ="user";

    public $username, $name, $password;

    function rules()
    {
        return[
            ['field' => 'username',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'name',
            'label' => 'Name',
            'rules' => 'required'],
        ];
    }

    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["user_id" => $id])->row();
    }

    public function save()
    {
        $post = $this->input->post();
        $this->username = $post['username'];
        $this->name = $post['name'];
        $this->password = password_hash(123456, PASSWORD_DEFAULT);
        $this->role_access = $post['role_access'];
        return $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $this->username = $post['username'];
        $this->name = $post['name'];
        return $this->db->update($this->_table, $this, array('user_id'=> $post['user_id']));
    }


    public function getAll()
    {
        $this->db->order_by('name', 'ASC');
        return $this->db->get($this->_table)->result();
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("user_id" => $id));
    }

    public function reset_model($id)
    {

     $sandi = 123456;
     $sandihash = password_hash($sandi, PASSWORD_DEFAULT);
     $resetsandi = array(
        'password' => $sandihash);
     return $this->db->update($this->_table, $resetsandi, array('user_id'=> $id));
 }

   // auth function
 public function get_user_by_username($username)
 {
    $arr_data = array('username' => $username, 'role_access != Operator');
    return $this->db->get_where($this->_table, $arr_data)->row();
}
   //akhir auth function
}
?>