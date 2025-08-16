<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    private $_table ="ehm";

    function rules()
    {
        return[

            ['field' => 'befstartTime',
            'label' => 'Name',
            'rules' => 'required'],

            ['field' => 'befstopTime',
            'label' => 'Name',
            'rules' => 'required'],
        ];
    }

    public function findData(){
        $_get = $this->input->get();
        @$_equipt = $_get['equipt'];
        @$_job = $_get['job'];
        @$startDate = $_get['startDate'];
        @$endDate = $_get['endDate'];
        @$_opr = $_get['opr'];

        if ($_equipt != "Not") {
            $query = $this->db->query("SELECT * FROM ehm WHERE loader = '$_equipt' AND tanggal BETWEEN '$startDate' AND '$endDate' AND status_aktif = 0 ORDER BY tanggal ASC");
        }else{
            $query = $this->db->query("SELECT * FROM ehm WHERE tanggal BETWEEN '$startDate' AND '$endDate' AND status_aktif = 0 ORDER BY tanggal ASC");
        }
        return $query->result(); // return berupa array objek
    }

    public function findAll(){
        $query = $this->db->query("SELECT * FROM ehm WHERE status_aktif = 0 ORDER BY tanggal ASC");
        return $query->result(); // return berupa array objek
    }
    
    public function findExport($tgl_awal, $tgl_akhir){
        $query = $this->db->query("SELECT * FROM ehm WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status_aktif = 0 ORDER BY tanggal ASC");
        return $query->result(); // return berupa array objek
    }

    public function update()
    {
        $post = $this->input->post();
        $awal = strtotime($post['befstartTime']);
        $akhir = strtotime($post['befstopTime']);
        $selisih = $akhir-$awal;
        $jam   = floor($selisih / (60 * 60));
        $menit = $selisih - ( $jam * (60 * 60) );
        $detik = $selisih % 60;
        $grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

        $tanggal_new = date('Y-m-d H:i:s', $awal);
        $this->tanggal = $tanggal_new;
        $this->start_job = $post['befstartTime'];
        $this->stop_job = $post['befstopTime'];
        $this->usage_total = $grand_total_usage_hm;

        return $this->db->update($this->_table, $this, array('idehm'=> $post['idehm']));
    }

    public function delete($id)
    {

        return $this->db->delete($this->_table, array("idehm" => $id));
    }

}