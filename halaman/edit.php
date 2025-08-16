	<div class="edit-profile mb-5 shadow-sm p-2 mb-5 bg-body rounded">
		<a href="?page=profile" class="text-dark text-decoration-none"><h5><i class="fa fa-arrow-left" aria-hidden="true"></i> Ubah Profil</h5></a>
	</div>

	<div class="row mt-3">
		<div class="card-body">
			<img src="form-user.png" class="rounded-circle rounded mx-auto d-block profil-pic" alt="img" style="max-width: 85px;">
			<h6 class="text-center text-danger fw-bold">Ubah Foto Profil</h6>
		</div>
	</div>
	<hr>
	<div class="row">
		<h5 class="fw-bold">Info Profil</h5>
		<form action="" method="post">
			<div class="row align-items-center">
				<div class="col">
					<input type="" readonly value="Nama" class="form-control-plaintext text-muted">
					<input type="" readonly value="Username" class="form-control-plaintext text-muted">
				</div>
				<div class="col">
					<input type="" name="name" value="<?= $_GET['a']; ?>" class="form-control-plaintext">
					<input type="" name="username" value="<?= $_GET['b']; ?>" class="form-control-plaintext">
					<input type="hidden" name="user_id" value="<?= $_GET['c']; ?>">
				</div>
			</div>
			<div class="d-grid mt-4">
				<button class="btn btn-danger" type="submit" name="btneditprofil">Simpan</button>
			</div>
		</form>
	</div>

	<?php 
	if(isset($_POST['btneditprofil'])){
		$a = $_POST['name'];
		$b = $_POST['username'];
		$id = $_POST['user_id'];
		$query = "UPDATE user SET username = '$b', name = '$a' WHERE user_id = '$id'";
		if(mysqli_query($conn, $query)){
			header("location:index.php?page=logout");
		}
	}
?>