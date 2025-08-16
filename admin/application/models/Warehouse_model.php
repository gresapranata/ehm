<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_model extends CI_Model {

    private $_table ="warehouse";

    public function getAll()
    {
        return $this->db->get($this->_table)->result();
    }
}