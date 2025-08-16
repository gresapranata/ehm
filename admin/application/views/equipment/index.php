            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="<?= base_url('equipment');?>">Equipment</a></li>
                    </ol>
                </div>
            </div>
            <!-- row -->

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row"> 
                                    <div class="col-6">
                                        <h4 class="card-title">Daftar Equipment</h4>
                                    </div> 
                                    <div class="col-6 text-right">
                                        <a href="<?= base_url('equipment/formAdd')?>" class="btn btn-primary btn-sm btn-rounded"><i class="fa fa-plus"></i> Add</a>
                                    </div> 
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Name</th>
                                                <th>Status</th>
                                                <th align="center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $num=1;
                                            foreach ($equipment as $data) : ?>
                                                <tr>
                                                    <td><?= $num++; ?></td>
                                                    <td><?= $data->name; ?></td>
                                                    <td><?= $data->status; ?></td>
                                                    <td>
                                                        <a href="<?= base_url('equipment/edit/'.$data->idequipment);?>"><i class="fa fa-pencil text-primary mr-2"></i></a>
                                                        <a href="<?= base_url('equipment/delete/'.$data->idequipment);?>" class="tombol-hapus"><i class="fa fa-trash text-danger"></i></a>
                                                    </td>
                                                </tr>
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