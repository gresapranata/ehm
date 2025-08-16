<?php
// mengaktifkan session php
session_start();
require 'koneksi.php';
if (isset($_POST['btnLogin'])) {
	$get_user_id = $_POST['username'];
	$get_password =$_POST['password'];
	$data = mysqli_query($conn, "SELECT * FROM user WHERE username='$get_user_id'") or die(mysqli_error($conn));
	// menghitung jumlah data yang ditemukan
	echo $cek = mysqli_num_rows($data);
	$row = mysqli_fetch_array($data);
	$passwordHash = $row['password'];

	if($cek > 0)
	{
		if(password_verify($get_password, $passwordHash)){
			$_SESSION['username'] = $get_user_id;
			$_SESSION['status'] = "login";
			header("location:index.php?page=job");
		}else{
			header("location:login.php?pesan=gagal");
		}
	}else{
		header("location:login.php?pesan=gagal");
	}
}
?>