            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="<?= base_url('job');?>">List Job</a></li>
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
                            <div class="row"> 
                                <div class="col-6">
                                    <h4 class="card-title">List Job</h4>
                                </div> 
                                <div class="col-6 text-right">
                                    <a href="<?= base_url('job/formAdd')?>" class="btn btn-primary btn-sm btn-rounded"><i class="fa fa-plus"></i> Add</a>
                                </div> 
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover zero-configuration">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Job Name</th>
                                            <th align="center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $num=1;
                                        foreach ($job as $data) : ?>
                                            <tr>
                                                <td><?= $num++; ?></td>
                                                <td><?= $data->job_name; ?></td>
                                                <td>
                                                    <a href="<?= base_url('job/edit/'.$data->id_list_job);?>"><i class="fa fa-pencil text-primary mr-2"></i></a>
                                                    <a href="<?= base_url('job/delete/'.$data->id_list_job);?>" class="tombol-hapus"><i class="fa fa-trash text-danger"></i></a>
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