    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="<?= base_url('assigment');?>">Job Order Assigment</a></li>
            </ol>
        </div>
    </div>
    <!-- row -->

    <div class="flashoperator" data-flashdata="<?= $this->session->flashdata('foperator'); ?>"></div>

    <div class="flashstartjob" data-flashdata="<?= $this->session->flashdata('fstartjob'); ?>"></div>

    <?php if($this->session->flashdata('foperator')) : ?>
        <!-- <?php echo $this->session->flashdata('foperator'); ?> -->
    <?php endif; ?>

    <?php if($this->session->flashdata('fstartjob')) : ?>
        <!-- <?php echo $this->session->flashdata('fstartjob'); ?> -->
    <?php endif; ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">MACHINES</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>MACHINE</th>
                                        <th>OPERATOR</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php foreach ($equip as $data): ?>

                                    <!-- Modal -->
                                    <div class="modal fade" id="addjob<?=$data->name;?>">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Job Order to WL-<?= substr($data->name, 10,2);?></h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                   <form action="<?php echo base_url('assigment/addassigment'); ?>" method="post">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <label class="input-group-text">Job name</label>
                                                        </div>
                                                        <input type="hidden" name="id_equipment" value="<?= $data->idequipment; ?>">
                                                         <select class="custom-select" name="job_id">
                                                            <option selected disabled>Choose job name</option>
                                                            <?php foreach($assigJob as $showJob) : ?>
                                                                <option value="<?= $showJob->id_list_job." ".$showJob->id_make_job; ?>"><?= $showJob->job_name."->".$showJob->wh_code; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <tr>
                                        <td>
                                            <button type="button" class="btn btn-dark btn-sm" data-toggle="modal" data-target="#addjob<?=$data->name;?>"><i class="fa fa-plus" aria-hidden="true"></i> Assign Job</button>
                                        </td>

                                        <td> 
                                            <h6 class="mb-0" data-toggle="collapse" data-target="#assign<?= $data->name;?>" aria-expanded="true" aria-controls="assign<?= $data->name;?>"><?= $data->name; ?></h6>                                 
                                        </td>

                                       <td>
                                            <span data-toggle="modal" data-target="#addOprs<?=$data->name;?>" class="label label-pill label-secondary mr-1"><i class="fa fa-user-plus" aria-hidden="true"></i></span>
                                            <?php 
                                            $query = $this->db->query("SELECT idequipment, equipment.name, user.name as opr_name, id, user.user_id FROM operator_active
                                                INNER JOIN user ON user.user_id = operator_active.user_id
                                                INNER JOIN equipment ON equipment.idequipment = operator_active.id_equipment
                                                WHERE equipment.name='$data->name'")->result(); // return berupa array objek
                                                foreach ($query as $key) : ?>
                                                    <div class="d-inline-flex p-0 bd-highlight">
                                                       <a class="text-decoration-none text-muted" href="<?php echo base_url('assigment/delete/'); ?><?= $key->user_id; ?>">
                                                           <span class="badge badge-pill"><i class="fa fa-times" aria-hidden="true"></i>
                                                            </a><p class="text-muted mr-1 operator_assigment"><?= $key->opr_name;?></p>
                                                           <?php endforeach; ?>
                                                       </div>

                                        </td>
                                            <td><button class="btn btn-info btn-sm"><?= $data->status; ?></button></td>
                                        </tr>

                                        <!-- modal add operator -->
                                        <div class="modal fade" id="addOprs<?=$data->name;?>">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Operator Assign to WL-<?= substr($data->name, 10,2);?></h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">

                                                     <form action="<?php echo base_url('assigment/add'); ?>" method="post">
                                                        <input type="hidden" name="idequipment" value="<?= $data->idequipment; ?>">
                                                        <select name="name_opr" class="js-example-basic-single js-state form-control">
                                                        <option></option>
                                                                <?php foreach($getUser as $showUser) : ?>
                                                                    <option value="<?= $showUser->user_id; ?>"><?= $showUser->name; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="modal-footer">
                                                            <button class="btn btn-primary" name="btnaddopertor" type="submit">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end add operator -->

                                        <td colspan="4">
                                            <div class="accordion" id="accordion-<?= $data->name; ?>">
                                                <div id="assign<?= $data->name; ?>" class="collapse" data-parent="#accordion-<?= $data->name; ?>">
                                                 <div class="card-body">
                                                    <table class="table bg-white" cellpadding="0" cellspacing="1">
                                                       <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Job</th>
                                                            <th>Plan</th>
                                                            <th>Warehouse</th>
                                                            <th>Operator</th>
                                                            <th>Start</th>
                                                            <!--<th>Finish</th>-->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $num=1; $datenow = date('d-m-Y');
                                                        $getJobByEquipment = $this->db->query("SELECT * FROM assigment_job
                                                            INNER JOIN list_job ON list_job.id_list_job = assigment_job.idjob
                                                            INNER JOIN make_job ON make_job.id_make_job = assigment_job.make_job_id
                                                            INNER JOIN warehouse ON warehouse.idwh = make_job.id_warehouse
                                                            WHERE equipment_operator='$data->idequipment'
                                                            ORDER BY list_job.job_name ASC")->result();
                                                            foreach ($getJobByEquipment as $datajob) : ?>
                                                                <tr>
                                                                    <td><?= $num++; ?></td>
                                                                    <td><?= $datajob->job_name; ?></td>
                                                                    <td><?= $datajob->date_usage; ?></td>
                                                                    <td><?= $datajob->detail; ?></td>
                                                                    <td>
                                                                        <?php
                                                                        $getopraktif = $this->db->query("SELECT nama_operator FROM assigment_job
                                                                            INNER JOIN ehm ON ehm.idehm = assigment_job.id_ehm
                                                                            WHERE equipment_operator='$data->idequipment' AND id_assigment = '$datajob->id_assigment'")->row();
                                                                            echo @$dataname = $getopraktif->nama_operator; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $getehm = $this->db->query("SELECT start_job FROM assigment_job
                                                                                INNER JOIN ehm ON ehm.idehm = assigment_job.id_ehm
                                                                                WHERE equipment_operator='$data->idequipment' AND id_assigment = '$datajob->id_assigment'")->row();
                                                                            @$datastartjob = $getehm->start_job;
                                                                            if ($datastartjob != "") {
                                                                               echo date('d-m-Y H:i:s', strtotime($datastartjob));
                                                                           }else{
                                                                            ?>
                                                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#startJob<?=$datajob->id_assigment;?>"><i class="fa fa-plus" aria-hidden="true"></i> Start</button>
                                                                        <?php } ?>
                                                                    </td>
                                                            <!--<td>-->
                                                            <!--    <a href="#" class="btn btn-danger btn-sm">FINISH</a>-->
                                                            <!--</td>-->
                                                        </tr>

                                                        <!-- modal add operator -->
                                                        <div class="modal fade" id="startJob<?=$datajob->id_assigment;?>">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Start Job <?=$datajob->job_name;?></h5>
                                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="<?php echo base_url('assigment/startjob'); ?>" method="post">
                                                                            <input type="hidden" name="job_name" value="<?=$datajob->job_name;?>">
                                                                            <input type="hidden" name="loader" value="<?=$data->name;?>">
                                                                            <input type="hidden" name="warehouse" value="<?=$datajob->wh_code;?>">
                                                                            <input type="hidden" name="id_assign" value="<?=$datajob->id_assigment;?>">
                                                                            
                                                                            <div class="form-group mx-sm-3 mb-2">
                                                                                <label for="datalistOptions" class="form-label">Choose operator</label>
                                                                                 <select name="name_opr" class="form-control">
                                                                                    <option>-Pilih-</option>
                                                                                    <?php
                                                                                    $getUserEquipment = $this->db->query("SELECT * FROM operator_active
                                                                                        INNER JOIN user ON user.user_id = operator_active.user_id
                                                                                        WHERE id_equipment = '$data->idequipment'")->result();
                                                                                        foreach($getUserEquipment as $show) : ?>
                                                                                            <option><?= $show->name; ?></option>
                                                                                    <?php endforeach; ?>
                                                                                </select>
                                                                            </div>
                                                                                <div class="card-footer">
                                                                                    <button type="submit" class="btn btn-primary mb-2" name="btnstart">Assign</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end add operator -->

                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- #/ container -->