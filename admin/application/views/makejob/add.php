                                     <div class="row page-titles mx-0">
                                        <div class="col p-md-0">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                                                <li class="breadcrumb-item active"><a href="<?= base_url('make_job');?>">Make Job</a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h4 class="card-title">Make Job</h4>
                                                        <div class="basic-form">
                                                            <form method="post" action="<?php echo base_url('makejob/add'); ?>">
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Job Name</label>
                                                                    <div class="col-sm-10">
                                                                        <select name="id_job_name" class="form-control<?php echo form_error('id_job_name') ? 'is-invalid':'' ?>">
                                                                            <option selected disabled>Select Job</option>
                                                                            <?php foreach ($job as $data) : ?>
                                                                                <option value="<?= $data->id_list_job?>"><?= $data->job_name?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('id_job_name') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                   <label class="col-sm-2 col-form-label">Duration</label>
                                                                   <div class="col-sm-10">
                                                                    <input type="text" name="duration" class="form-control" placeholder="Dalam format menit">
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('duration') ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Warehouse</label>
                                                                <div class="col-sm-10">
                                                                    <select name="id_warehouse" class="form-control<?php echo form_error('id_warehouse') ? 'is-invalid':'' ?>">
                                                                        <option selected disabled>Select Warehouse</option>
                                                                        <?php foreach ($wh as $data) : ?>
                                                                            <option value="<?= $data->idwh?>"><?= $data->wh_code?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('id_warehouse') ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Date & Time Usage</label>
                                                                <div class="col-sm">
                                                                    <div class="form-material">
                                                                        <input type="text" name="date_usage" class="form-control" placeholder="Select date usage" id="mdate">
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('date_usage') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm">
                                                                    <div class="form-material">
                                                                        <input type="text" name="time_usage" class="form-control" placeholder="Select time usage" id="timepicker">
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('time_usage') ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <div class="col-sm-10">
                                                                    <button type="submit" class="btn btn-dark">Save</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>