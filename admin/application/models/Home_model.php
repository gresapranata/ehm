<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

	private $_table ="ehm";

	private $_table_make_job ='assigment_job';

	function rules()
	{
		return[

			['field' => 'stop_time',
			'label' => 'Name',
			'rules' => 'required'],
		];
	}

	public function getOperatorAktif()
	{
		$query = $this->db->query("SELECT * FROM ehm WHERE status_aktif=1");
    	return $query->result(); // return berupa array objek
    }

    public function getDataOperatorUntukIkon()
    {
    	$query = $this->db->query("SELECT * FROM ehm WHERE status_aktif=1");
    	return $query->num_rows(); // return berupa array objek
    }

    public function countUser()
    {
    	$query = $this->db->query("SELECT * FROM user");
    	return $query->num_rows(); // return berupa array objek
    }

    public function countEHM()
    {
    	$query = $this->db->query("SELECT * FROM ehm");
    	return $query->num_rows(); // return berupa array objek
    }

    public function countAssigment()
    {
    	$query = $this->db->query("SELECT * FROM make_job");
    	return $query->num_rows(); // return berupa array objek
    }


    public function countListJob()
    {
    	$query = $this->db->query("SELECT * FROM list_job");
    	return $query->num_rows(); // return berupa array objek
    }


    public function update()
    {
    	$post = $this->input->post();

    	$idhm = $post['idehm'];

    	$this->db->select('tanggal, start_job');
    	$this->db->where('idehm', $idhm);
    	$data = $this->db->get($this->_table)->result();
    	foreach ($data as $key) {}
    		$awal = strtotime($key->start_job);
    	$akhir = strtotime($post['stop_time']);
    	$selisih = $akhir-$awal;
    	$jam   = floor($selisih / (60 * 60));
    	$menit = $selisih - ( $jam * (60 * 60) );
    	$detik = $selisih % 60;
    	$grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

    	$this->stop_job = date('Y-m-d H:i:s', strtotime($post['stop_time']));
    	$this->usage_total = $grand_total_usage_hm;
    	$this->status_aktif = 0;
    	$this->db->update($this->_table, $this, array('idehm'=> $post['idehm']));
    	$updateNoteAssigment = array(
    		'id_ehm' => '',
    		'note' => 0);
    	return $this->db->update($this->_table_make_job, $updateNoteAssigment, array('id_ehm' => $post['idehm']));
    }

    public function updateAuto($id)
    {
    	$stop_job=0;
    	$status_aktif;
    	$tanggal_akhir;
    	$usage_total;

    	$this->db->select('tanggal, start_job');
    	$this->db->where('idehm', $id);
    	$data = $this->db->get($this->_table)->result();
    	foreach ($data as $key) {}

    		$awal = strtotime($key->tanggal);
    	$akhir = strtotime(date('Y-m-d H:i:s'));
    	$time_stop = date('Y-m-d H:i:s');
    	$selisih = $akhir-$awal;
    	$jam   = floor($selisih / (60 * 60));
    	$menit = $selisih - ( $jam * (60 * 60) );
    	$detik = $selisih % 60;
    	$grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;
    	$this->stop_job = $time_stop;
    	$this->usage_total = $grand_total_usage_hm;
    	$this->status_aktif = 0;
    	$this->db->update($this->_table, $this, array('idehm'=> $id));

    	$updateNoteAssigment = array(
    		'id_ehm' => '',
    		'note' => 0);

    	return $this->db->update($this->_table_make_job, $updateNoteAssigment, array('id_ehm' => $id));
    }


    public function getAll()
    {
    	return $this->db->get($this->_table)->result();
    }

}