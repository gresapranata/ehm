                                     <div class="row page-titles mx-0">
                                        <div class="col p-md-0">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                                                <li class="breadcrumb-item active"><a href="<?= base_url('equipment');?>">Equipment</a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                         <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="card-title">Update Data</h4>
                                                    <div class="basic-form">
                                                        <form method="post" action="">
                                                            <div class="form-group row">
                                                                <input type="hidden" name="idequipment" value="<?= $equipment->idequipment; ?>">
                                                                <label class="col-sm-2 col-form-label">Nama Equipment</label>
                                                                <div class="col-sm-10 mb-3">
                                                                    <input value="<?= $equipment->name; ?>" type="text" class="form-control <?php echo form_error('name') ? 'is-invalid':'' ?>" placeholder="Job Name" name="name" id="name">
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('name') ?>
                                                                    </div>
                                                                </div>
                                                                <label class="col-sm-2 col-form-label">Status Equipment</label>
                                                                <div class="col-sm-10">
                                                                    <input value="<?= $equipment->status; ?>" type="text" class="form-control <?php echo form_error('status') ? 'is-invalid':'' ?>" placeholder="Status" name="status" id="status">
                                                                    <small>Use Ready Or Not Ready</small>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('status') ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <div class="col-sm-10">
                                                                    <button type="submit" class="btn btn-dark">Update Data</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>