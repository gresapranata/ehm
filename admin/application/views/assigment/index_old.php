    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="<?= base_url('make_job');?>">List Job</a></li>
            </ol>
        </div>
    </div>
    <!-- row -->

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
               <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>

               <?php if($this->session->flashdata('flash')) : ?>
                <!-- <?php echo $this->session->flashdata('flash'); ?> -->
            <?php endif; ?>
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Assigment Job</h4>

                    <p class="text-muted"><code></code>
                    </p>
                    <div id="accordion-one" class="accordion">

                        <?php foreach ($equip as $data): ?>

                            <div class="card">
                                <div class="card-header" data-target="" id="">
                                    <h5 data-name="<?= $data->name; ?>" class="mb-0" data-toggle="collapse" data-target="#data<?= $data->name; ?>" aria-expanded="true" aria-controls="data"><i class="fa fa-pencil" aria-hidden="true"></i>

                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addjob<?=$data->name;?>"><?= $data->name; ?></button>
                                    </h5>

                                    <!-- Modal -->
                                    <div class="modal fade" id="addjob<?=$data->name;?>">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add Job to WL-<?= substr($data->name, 10,2);?></h5>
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
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div id="data<?= $data->name; ?>" class="collapse" data-parent="#accordion-one">
                                <div class="card-body">
                                    <form method="post" action="<?php echo base_url('assigment/add'); ?>"> 
                                        <div class="input-group mb-3">
                                            <button class="btn btn-outline-primary btn-sm" type="submit" name="btnaddopertor">Add Operator</button>
                                            <input type="hidden" name="idequipment" value="<?= $data->idequipment; ?>">
                                            <select class="custom-select" name="name_opr">
                                                <option selected disabled>Choose operator</option>
                                                <?php foreach($getUser as $showUser) : ?>
                                                    <option value="<?= $showUser->user_id; ?>"><?= $showUser->name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </form>

                                    <?php
                                    $query = $this->db->query("SELECT idequipment, equipment.name, user.name as opr_name, id, user.user_id FROM operator_active
                                        INNER JOIN user ON user.user_id = operator_active.user_id
                                        INNER JOIN equipment ON equipment.idequipment = operator_active.id_equipment
                                                WHERE equipment.name='$data->name'")->result(); // return berupa array objek

                                                foreach ($query as $key) : ?>

                                                    <div class="d-inline-flex p-2 bd-highlight">

                                                      <a class="text-decoration-none text-muted" href="<?php echo base_url('assigment/delete/'); ?><?= $key->user_id; ?>"> <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                                          <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                      </svg><?= $key->opr_name; ?></a>

                                                  </div>

                                              <?php endforeach; ?>

                                             <!--  <form>
                                                <label for="exampleDataList" class="form-label">Data operator</label>
                                                <input class="form-control" list="datalistOptions" id="exampleDataList" placeholder="Type to search...">
                                                <datalist id="datalistOptions">
                                                    <?php foreach ($getUser as $fetchOperator) : ?>
                                                        <option value="<?= $fetchOperator->name; ?>">
                                                      <?php endforeach; ?>
                                                  </datalist>
                                              </form> -->

                                              <div class="table-responsive mt-4">
                                                <table class="table table-hover">
                                                    <thead>
                                                       <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Job Name</th>
                                                            <th>Plot</th>
                                                        </tr>
                                                    </thead>
                                                </thead>
                                                <tbody>
                                                    <?php $num=1; $datenow = date('d-m-Y');
                                                    $getJobByEquipment = $this->db->query("SELECT equipment_operator, job_name, detail FROM assigment_job
                                                        INNER JOIN list_job ON list_job.id_list_job = assigment_job.idjob
                                                        INNER JOIN make_job ON make_job.id_make_job = assigment_job.make_job_id
                                                        INNER JOIN warehouse ON warehouse.idwh = make_job.id_warehouse
                                                        WHERE equipment_operator='$data->idequipment' AND make_job.date_usage = '$datenow'
                                                ORDER BY id_assigment DESC")->result(); // return berupa array objek
                                                foreach ($getJobByEquipment as $data) : ?>
                                                    <tr>
                                                        <td><?= $num++; ?></td>
                                                        <td><?= $data->job_name; ?></td>
                                                        <td><?= $data->detail; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach ?>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- #/ container -->