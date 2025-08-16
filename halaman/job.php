<?php 
$num=1;
$userid = $data['user_id'];
$datenow = date('d-m-Y');
$nameopr = $data['name'];
$getAssigment = mysqli_query($conn,
	"SELECT id_assigment, equipment_operator, note, id_ehm, user.name AS 'opr_Name', list_job.job_name AS 'Job Name', warehouse.wh_code, equipment.name AS 'unit', equipment.idequipment AS 'idequip', ehm.nama_operator FROM assigment_job
	INNER JOIN operator_active ON operator_active.id_equipment = assigment_job.equipment_operator
	INNER JOIN equipment ON equipment.idequipment = assigment_job.equipment_operator
	INNER JOIN user ON user.user_id = operator_active.user_id
	INNER JOIN make_job ON make_job.id_make_job = assigment_job.make_job_id
	INNER JOIN list_job ON list_job.id_list_job = make_job.id_job_name
	INNER JOIN warehouse ON warehouse.idwh = make_job.id_warehouse
	LEFT JOIN ehm ON ehm.idehm = assigment_job.id_ehm
	WHERE user.user_id = '$userid'"
) or die(mysqli_error($conn));

$fetch = mysqli_fetch_assoc($getAssigment);
$namaEquipment = $fetch['unit'];
?>
<div class="col-md-6 job">

	<div class="card">
		<div class="card-body">
			<table border="0" cellpadding="5">
				<tr>
					<td>Operator</td>
					<td>:</td>
					<td><?= $data['name']; ?></td>
				</tr>
				<tr>
					<td>Unit Plot</td>
					<td>:</td>
					<td><?= "WL-".substr($namaEquipment, 10); ?></td>
				</tr>
			</table>
		</div>
	</div>
	<?php
	if(@$_GET['opact'] AND @$_GET['eqtp']){
		if($_GET['opact'] == $nameopr){
			echo '<div class="alert alert-danger mt-3" role="alert">
			Job <strong>'.$_GET['jbname'].'</strong> masih running!
			</div>';
		}else{
			echo '<div class="alert alert-warning mt-3" role="alert">
			Job <strong>'.$_GET['opact'].'</strong> masih berjalan pada unit <strong>WL-'.substr($_GET['eqtp'], 10).'!</strong>
			</div>';
		}
	}elseif (@$_GET['notif'] == 1) {
		@$opr_act = $_GET['opraktif'];
		echo '<div class="alert alert-warning d-flex align-items-center mt-3" role="alert">
		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Warning:">
		<path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
		</svg>
		<div>
		Maaf <strong>'.$nameopr.'</strong> anda tidak punya akses!. Silahkan hubungi <strong>'.$opr_act.'</strong> atau PIC untuk stop job terlebih dahulu!
		</div>
		</div>';
	}
	?>

	<table class="table mt-3">
		<tr>
			<th>#</th>
			<th>Job Name</th>
			<th>Plot</th>
			<th>Act</th>
		</tr>
		<tr>
			<?php while ($row = mysqli_fetch_array($getAssigment)) { ?>
				<td><?= $num++; ?></td>
				<td><?= $row['Job Name'] ?></td>
				<td><?= $row['wh_code']; ?></td>
				<td>
					<?php
					if($row['note'] > 0){ ?>
						<a name="link_stop" class="badge link_stop" href="index.php?page=stop_ehm&idas=<?= $row['id_assigment']; ?>&idhm=<?= $row['id_ehm']; ?>">Stop</a>
					<?php }else{
						?>
						<a name="link_start" class="badge link_start" href="index.php?page=start_ehm&id=<?= $row['id_assigment'];?>&opr_name=<?= $row['opr_Name'];?>&jobname=<?= $row['Job Name'];?>&namawh=<?= $row['wh_code'];?>&namaunit=<?= $row['unit'];?>&idequipment=<?= $row['equipment_operator'];?>">Start</a>
					<?php } ?>
				</td>
			</tr>
		<?php } ?>
	</table>
</div>