<div class="col-md-6 job">
	<h2 class="mb-3">Job <?= $data['name']; ?></h2>

	<table class="table">
		<tr>
			<th>#</th>
			<th>Detail</th>
			<th>Posisi</th>
			<th>Unit</th>
			<th>Aksi</th>
		</tr>
		<tr>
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
				WHERE user.user_id = '$userid'
				ORDER BY list_job.job_name ASC"
			) or die(mysqli_error($conn));

			while ($row = mysqli_fetch_array($getAssigment)) { ?>
			<td>
			    <?php 
			    if($row['note'] > 0 ){
			      echo "<strong>".$num++."<strong>";
			    }else{
			      echo $num++;
			    }
			    ?>
			</td>
			<td>
			    <?php 
			    if($row['note'] > 0 ){
			      echo "<strong>".$row['Job Name']."<strong>";
			    }else{
			      echo $row['Job Name'];
			    }
			    ?>
			</td>
			<td>
			    <?php 
			    if($row['note'] > 0 ){
			      echo "<strong>".$row['wh_code']."<strong>";
			    }else{
			      echo $row['wh_code'];
			    }
			    ?>
			</td>
			<td><?php 
			if($row['unit'] == 'SGTLDR856H91')
			{
			 if($row['note'] > 0 ){
			      echo "<strong>91<strong>";
			    }else{
			      echo "91";
			    }
			}elseif ($row['unit'] == 'SGTLDR856H92') {
			    if($row['note'] > 0 ){
			      echo "<strong>92<strong>";
			    }else{
			      echo "92";
			    }
			}else{
			    if($row['note'] > 0 ){
			      echo "<strong>93<strong>";
			    }else{
			      echo "93";
			    }
			}
			?>
			<td>
					<?php
					if($row['note'] > 0){ ?>
						<a name="link_start" class="badge bg-danger link_start" href="index.php?page=stop_ehm&idas=<?= $row['id_assigment']; ?>&idhm=<?= $row['id_ehm']; ?>">Stop</a>
					<?php }else{ ?>
						<a name="link_start" class="badge bg-success link_start" href="index.php?page=start_ehm&id=<?= $row['id_assigment']; ?>&opr_name=<?= $row['opr_Name']; ?>&jobname=<?= $row['Job Name']; ?>&namawh=<?= $row['wh_code']; ?>&namaunit=<?= $row['unit']; ?>&idequipment=<?= $row['equipment_operator']; ?>">Start</a>
					<?php } ?>
				</td>
			</tr>
		<?php } ?>
	</table>
</div>