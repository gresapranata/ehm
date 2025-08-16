<?php
$idas = $_GET['idas'];
$idhm = $_GET['idhm'];

$getEHMAktif = mysqli_query($conn, "SELECT tanggal, start_job FROM ehm WHERE idehm = '$idhm'");
$fetchEHMStartJob = mysqli_fetch_array($getEHMAktif) or die(mysqli_error($conn));

$awal = strtotime($fetchEHMStartJob['tanggal']."".$fetchEHMStartJob['start_job']);

$akhir = strtotime(date('d-m-Y H:i:s'));
$time_stop = date('H:i:s');
$tanggal_akhir = date('d-m-Y');
$selisih = $akhir-$awal;
$jam   = floor($selisih / (60 * 60));
$menit = $selisih - ( $jam * (60 * 60) );
$detik = $selisih % 60;

$grand_total_usage_hm = $jam.":".floor($menit/60).":".$detik;

$updateass = mysqli_query($conn, "UPDATE assigment_job SET note = 0, id_ehm = '' WHERE id_assigment ='$idas'") or die(mysqli_error($conn));

$query = "UPDATE ehm SET tanggal_akhir = '$tanggal_akhir', stop_job = '$time_stop', usage_total = '$grand_total_usage_hm', status_aktif =0 WHERE idehm ='$idhm'";

$run = mysqli_query($conn, $query) or die(mysqli_error($conn));

if($run){
  echo "<script type='text/javascript'>alert('EHM berhasil di stop!.'); window.location.href='index.php?page=job';</script>";
}

?>