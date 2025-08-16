const flashData = $('.flash-data').data('flashdata');
if(flashData){
	Swal.fire({
		title: "Data",
		text: "Berhasil "+flashData,
		icon: "success",
		timer: 1000,
		showConfirmButton: false
	});
}

const flashDataOperator = $('.flashoperator').data('flashdata');
if(flashDataOperator){
	Swal.fire({
		text: "Job "+flashDataOperator,
		icon: "error",
		timer: 4000,
		showConfirmButton: false
	});
}

const flashStartJob = $('.flashstartjob').data('flashdata');
if(flashStartJob){
	Swal.fire({
		text: "Job "+flashStartJob,
		icon: "success",
		timer: 1500,
		showConfirmButton: false
	});
}

$(".tombol-hapus").on('click', function(e){
	e.preventDefault();

	const href = $(this).attr('href');

	Swal.fire({
		title: "Anda yakin?",
		text: "Data akan terhapus!",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Yes, delete it!"
	}).then((result) => {
		if (result.isConfirmed) {
			document.location.href= href;
		}
	});

	
});

$(document).ready(function() {
        // Untuk sunting
	$('#edit-data').on('show.bs.modal', function (event) {
            var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
            var modal          = $(this)

            // Isi nilai pada field
            modal.find('#idehm').attr("value",div.data('id'));

    });
});

$(document).ready(function(){

	const delay = 2000; // 2 detik

    // Dapatkan elemen alert
	const alertElement = document.getElementById('myAlert');

    // Tampilkan alert (opsional, jika ingin alert ditampilkan terlebih dahulu)
    // alertElement.classList.add('show'); // Tambahkan class 'show' untuk menampilkan alert

    // Tunda redirect dengan setTimeout
	setTimeout(function() {
      // Hapus alert (opsional, jika ingin alert hilang sebelum redirect)
		alertElement.classList.remove('show');
		alertElement.classList.add('fade');
		setTimeout(function(){
			alertElement.style.display = 'none';
      }, 150); // Sesuaikan waktu fade dengan CSS

      // Redirect ke halaman baru
      window.location.href = "home"; // Ganti dengan URL tujuan
}, delay);
	// $(".alert-dismissible").fadeIn().delay(3000).fadeOut();
	// window.location.href = '`<?= base_url('home')?>`';
});

// $(document).ready(function(){
// 	$(".openAccordion h5").click(function(){
// 		var dataName = $(this).attr("data-name");
// 		$.ajax({
// 			type: "POST",
// 			url: base_url,
// 			data: 'name='+dataName,
// 			success: function (response) {

// 			}
// 		});
// 		console.log(base_url);
// 	});
// });

$(document).ready(function() {
	$('.js-example-basic-single').select2({
		width: "100%",
		placeholder: "Select a operator",
		allowClear: true
	});
});