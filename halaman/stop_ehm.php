<?php
$idas = $_GET['idas'];
$idhm = $_GET['idhm'];

$getEHMAktif = mysqli_query($conn, "SELECT tanggal, start_job, status_aktif, nama_operator FROM ehm WHERE idehm = '$idhm'");
$fetchEHMStartJob = mysqli_fetch_array($getEHMAktif) or die(mysqli_error($conn));

$namaopraktif = $fetchEHMStartJob['nama_operator'];
$opr_login = $data['name'];

if ($namaopraktif == $opr_login) {
  $awal = strtotime($fetchEHMStartJob['tanggal']);

  $akhir = strtotime(date('Y-m-d H:i:s'));
  $time_stop = date('Y-m-d H:i:s');
  $selisih = $akhir-$awal;
  $jam   = floor($selisih / (60 * 60));
  $menit = $selisih - ( $jam * (60 * 60) );
  $detik = $selisih % 60;

  $grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

  $updateass = mysqli_query($conn, "UPDATE assigment_job SET note = 0, id_ehm = '' WHERE id_assigment ='$idas'") or die(mysqli_error($conn));

  $query = "UPDATE ehm SET stop_job = '$time_stop', usage_total = '$grand_total_usage_hm', status_aktif =0 WHERE idehm ='$idhm'";

  $run = mysqli_query($conn, $query) or die(mysqli_error($conn));

  if($run){
    echo "<script type='text/javascript'>alert('EHM berhasil di stop!.'); window.location.href='index.php?page=job';</script>";
  }

// menghapus semua session
  unset($_SESSION['opr']);
  unset($_SESSION['equipment']);
}else{
  echo "<script type='text/javascript'>window.location.href='index.php?page=job&notif=1&opraktif=$namaopraktif';</script>";
}

?>