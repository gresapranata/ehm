<div class="row mb-5">
	<div class="col-md-12">
		<h5 class="card-title">EHM</h5>
	</div>
</div>

<div class="row">
	<div class="card">
		<div class="card-body">
			<img src="form-user.png" class="rounded-circle rounded mx-auto d-block profil-pic" alt="img" style="max-width: 75px;">
			<h3 class="text-center"><?= $data['name'];?></h3>
			<p class="text-center text-muted"><?= $data['username'];?></p>
		</div>
	</div>
</div>

<div class="row mt-3">

	<ul class="list-group-flush">
		<a href="?page=editprofile&a=<?= $data['name'];?>&b=<?= $data['username'];?>&c=<?= $data['user_id'];?>" class="list-group-item d-flex justify-content-between align-items-center logout">
			Ubah Profil
			<span class="badge bg-primary rounded-pill"><i class="fa-solid fa-pencil"></i></span>
		</a>
		<a href="?page=keamanan_akun&c=<?= $data['user_id'];?>" class="list-group-item d-flex justify-content-between align-items-center logout">
			Keamanan Akun
			<span class=""><i class="fa-solid fa-chevron-right"></i></span>
		</a>
		<a href="#" class="list-group-item d-flex justify-content-between align-items-center logout">
			Tentang Aplikasi
			<span class=""><i class="fa-solid fa-chevron-right"></i></span>
		</a>
		<a href="?page=logout" class="list-group-item d-flex justify-content-between align-items-center logout">
			Keluar
			<span class="badge bg-danger rounded-pill"><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
		</a>
	</ul>
</div>