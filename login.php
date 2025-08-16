<?php
session_start();
require 'header.php';
if(@$_SESSION['status']=="login")
{
	header("location:index.php");
}

?>
<div class="col-md-6">
	<div class="card mb-3">
		<div class="card-body">
			<h5 class="mb-4 text-center card-title">EHM-LOGIN</h5>
			<!-- cek pesan notifikasi -->
			<?php 
			if(isset($_GET['pesan'])){
				if($_GET['pesan'] == "gagal"){
					echo "<p class='text-center text-danger'>Username atau password salah!</p>";
				}else if($_GET['pesan'] == "logout"){
					echo "Anda telah berhasil logout";
				}else if($_GET['pesan'] == "belum_login"){
					echo "Anda harus login untuk mengakses halaman admin";
				}
			}
			?>
			<form method="post" action="proses_login.php">	
				<div class="form-floating mb-3">
					<input type="text" name="username" class="form-control" id="floatingInput">
					<label for="floatingInput">Username</label>
				</div>
				<div class="form-floating">
					<input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
					<label for="floatingPassword">Password</label>
				</div>
				<div class="d-grid gap-2 mt-5">
					<button class="btn btn-primary btn-lg" type="submit" name="btnLogin">Login</button>
				</div>
			</form>

		</div>
	</div>
	<center><small>&copy; Gresa P S 2025</small></center>
</div>

<?php
require 'footer.php';
?>