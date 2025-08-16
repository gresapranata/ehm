<?php
$conn = mysqli_connect("localhost","gresapsc_ehm","Mangga@12345","gresapsc_dbehm");

// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>