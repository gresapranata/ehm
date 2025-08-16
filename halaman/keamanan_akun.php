	<div class="edit-profile shadow-sm p-2 mb-4 bg-body rounded">
		<a href="?page=profile" class="text-dark text-decoration-none"><h5><i class="fa fa-arrow-left" aria-hidden="true"></i> EHM</h5></a>
	</div>

	<?php 
	if(@$_GET['cek'] == "gagal_update"){
		echo '<div class="col-md">
		<div class="alert alert-danger" role="alert">
		Kata sandi tidak sama!
		</div>
		</div>
		';
	}else{ ?>
		<p class="text-center text-muted"><small>Membuat kata sandi membantu Anda menjaga keamanan akun dan transaksi di Aplikasi EHM.</small></p>
	<?php } ?>

	<div class="row">
		<form action="" method="post">
			<div class="mb-3">
				<input type="hidden" name="user_id" value="<?= $_GET['c']?>">
				<input type="password" class="form-control" name="sandi" placeholder="Masukkan Kata Sandi Baru" required>
			</div>
			<div class="mb-3">
				<input type="password" class="form-control" name="ulang_sandi" placeholder="Masukkan Kata Sandi Baru" required>
			</div>

			<div class="d-grid mt-4">
				<button class="btn btn-danger" type="submit" name="btneditprofil">Buat Kata Sandi</button>
			</div>
		</form>
	</div>

	<?php 
	if(isset($_POST['btneditprofil'])){

		$sandi_awal = $_POST['sandi'];
		$sandi_akhir = $_POST['ulang_sandi'];
		$pass_new_hash = password_hash($_POST['ulang_sandi'], PASSWORD_DEFAULT);
		$id = $_POST['user_id'];

		if($sandi_awal <> $sandi_akhir){
			header("location:index.php?page=keamanan_akun&cek=gagal_update");
		}else{
			$query = "UPDATE user SET password = '$pass_new_hash' WHERE user_id = '$id'";

			if(mysqli_query($conn, $query)){
				header("location:index.php?page=logout");
			}
		}exit();
	}
?>