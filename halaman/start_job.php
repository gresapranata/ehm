<?php
$id = $_GET['id'];
$namaOperator = $_GET['opr_name'];
$namaJob = $_GET['jobname'];
$equipment = $_GET['namaunit'];
$namaWH = $_GET['namawh'];
$ideq = $_GET['idequipment'];

$tanggal_now = date('Y-m-d H:i:s');
$time_now = date('Y-m-d H:i:s');
$nama_operator = $namaOperator;
$job_description = $namaJob;
$warehouse = $namaWH;
$loader = $equipment;
$idehm = trim($loader.uniqid());

$get_equipment_running = mysqli_query($conn, "SELECT * FROM assigment_job WHERE equipment_operator = '$ideq' AND note = 1");
$row_data = mysqli_fetch_assoc($get_equipment_running);
$idehmaktif = $row_data['id_ehm'];
$count = mysqli_num_rows($get_equipment_running);

$get_opr_running = mysqli_query($conn, "SELECT idehm, nama_operator, job_description FROM ehm WHERE idehm = '$idehmaktif'");
$row_data_ehm_aktif = mysqli_fetch_assoc($get_opr_running);
$namaOprAktif = $row_data_ehm_aktif['nama_operator'];
$job_running = $row_data_ehm_aktif['job_description'];

if($count > 0){
  header("location:index.php?page=job&opact=$namaOprAktif&eqtp=$loader&jbname=$job_running");
}else{
  if ($job_description == "Sipil Support") {
    $type_a = "Warehouse";
  }elseif ($job_description == "Perawatan Alat Berat") {
    $type_a = "Repair And Maintenance";
  }elseif ($job_description == "Offloading To Truck") {
    $type_a = "Handling Out";
  }elseif ($job_description == "Discharging Dorong") {
    $type_a = "Handling Maintenance";
  }elseif ($job_description == "Engineering Support") {
    $type_a = "Handling Maintenance";
  }elseif ($job_description == "Cleaning Gudang") {
    $type_a = "Handling Maintenance";
  }else{
    $type_a = "Support";
  }

  $getAssigmentAktif = mysqli_query($conn, "SELECT * FROM ehm WHERE idehm = '$idehm'");
  $fetchEHMStartJob = mysqli_fetch_assoc($getAssigmentAktif);

  $query = "INSERT INTO ehm (idehm, nama_operator, type_a, job_description, loader, warehouse, tanggal, start_job, status_aktif) VALUES ('$idehm','$nama_operator','$type_a','$job_description','$loader','$warehouse','$tanggal_now', '$time_now', 1)";

  $updateIDEHM = mysqli_query($conn, "UPDATE assigment_job SET id_ehm = '$idehm', note = 1 WHERE id_assigment ='$id'") or die(mysqli_error($conn));

  $run = mysqli_query($conn, $query) or die(mysqli_error($conn));

  if($run){
    echo "<script type='text/javascript'>alert('EHM berhasil di start!.'); window.location.href='index.php?page=job';</script>";
  }
}

?>