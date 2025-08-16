                                     <div class="row page-titles mx-0">
                                        <div class="col p-md-0">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                                                <li class="breadcrumb-item active"><a href="<?= base_url('user_data');?>">User Data</a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h4 class="card-title">Add User Data</h4>
                                                        <div class="basic-form">
                                                            <form method="post" action="<?php echo base_url('userdata/add'); ?>">
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Username</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control <?php echo form_error('username') ? 'is-invalid':'' ?>" placeholder="User Name" name="username" id="username">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('username') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Name</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control <?php echo form_error('name') ? 'is-invalid':'' ?>" placeholder="Name" name="name" id="name">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('name') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Role Access</label>
                                                                    <div class="col-sm-10">
                                                                        <select class="form-control" name="role_access">
                                                                            <option selected disabled>-Choose-</option>
                                                                            <option value="Operator">Operator</option>
                                                                            <option value="Admin">Admin</option>
                                                                            <option value="PIC">PIC</option>
                                                                        </select>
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