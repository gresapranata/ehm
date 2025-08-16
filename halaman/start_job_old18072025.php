<?php
$id = $_GET['id'];
$namaOperator = $_GET['opr_name'];
$namaJob = $_GET['jobname'];
$equipment = $_GET['namaunit'];
$namaWH = $_GET['namawh'];

$tanggal_now = date('d-m-Y');
$time_now = date('H:i:s');
$nama_operator = $namaOperator;
$job_description = $namaJob;
$warehouse = $namaWH;
$loader = $equipment;
$idehm = $loader.uniqid().$time_now;

$getAssigmentAktif = mysqli_query($conn, "SELECT * FROM ehm WHERE idehm = '$idehm'");
$fetchEHMStartJob = mysqli_fetch_assoc($getAssigmentAktif);

$query = "INSERT INTO ehm VALUES ('$idehm','$nama_operator','$job_description','$loader','$warehouse','$tanggal_now', '-', '$time_now', '-', '-', 1)";

$updateIDEHM = mysqli_query($conn, "UPDATE assigment_job SET id_ehm = '$idehm', note = 1 WHERE id_assigment ='$id'") or die(mysqli_error($conn));

$run = mysqli_query($conn, $query) or die(mysqli_error($conn));

if($run){
  echo "<script type='text/javascript'>alert('EHM berhasil di start!.'); window.location.href='index.php?page=job';</script>";
}

?>