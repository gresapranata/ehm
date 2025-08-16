<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

	private $_table ="ehm";

	private $_table_make_job ='assigment_job';

	function rules()
	{
		return[

			['field' => 'tanggal_akhir',
			'label' => 'Name',
			'rules' => 'required'],

			['field' => 'stop_job',
			'label' => 'Name',
			'rules' => 'required'],
		];
	}

	public function getOperatorAktif()
	{
		$query = $this->db->query("SELECT * FROM ehm WHERE status_aktif=1");
    	return $query->result(); // return berupa array objek
    }

    public function update()
    {
    	$post = $this->input->post();

    	$idhm = $post['idehm'];

    	$idehm;
    	$tanggal_akhir;
    	$stop_job;
    	$status_aktif;
    	$usage_total;

    	$this->db->select('tanggal, start_job');
    	$this->db->where('idehm', $idhm);
    	$data = $this->db->get($this->_table)->result();
    	foreach ($data as $key) {}

    		$awal = strtotime($key->tanggal."".$key->start_job);
    	$akhir = strtotime(date('d-m-Y H:i:s'));
    	$time_stop = $post['stop_job'].':'.date('s');
    	$tanggal_akhir = date('d-m-Y');
    	$selisih = $akhir-$awal;
    	$jam   = floor($selisih / (60 * 60));
    	$menit = $selisih - ( $jam * (60 * 60) );
    	$detik = $selisih % 60;
    	$grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

    	$this->idehm = $post['idehm'];
    	$this->tanggal_akhir = $tanggal_akhir;
    	$this->stop_job = $time_stop;
    	$this->usage_total = $grand_total_usage_hm;
    	$this->status_aktif = 0;
    	$this->db->update($this->_table, $this, array('idehm'=> $post['idehm']));

    	$updateNoteAssigment = array('note' => 0);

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

    	$awal = strtotime($key->tanggal."".$key->start_job);
    	$akhir = strtotime(date('d-m-Y H:i:s'));
    	$time_stop = date('H:i:s');
    	$tanggal_akhir = date('d-m-Y');
    	$selisih = $akhir-$awal;
    	$jam   = floor($selisih / (60 * 60));
    	$menit = $selisih - ( $jam * (60 * 60) );
    	$detik = $selisih % 60;
    	$grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

    	$this->tanggal_akhir = $tanggal_akhir;
    	$this->stop_job = $time_stop;
    	$this->usage_total = $grand_total_usage_hm;
    	$this->status_aktif = 0;
    	$this->db->update($this->_table, $this, array('idehm'=> $id));

    	$updateNoteAssigment = array('note' => 0);

    	return $this->db->update($this->_table_make_job, $updateNoteAssigment, array('id_ehm' => $id));
    }


    public function getAll()
    {
    	return $this->db->get($this->_table)->result();
    }

}