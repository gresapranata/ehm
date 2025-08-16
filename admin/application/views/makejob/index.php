            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="<?= base_url('makejob');?>">Make Job</a></li>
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
                                    <h4 class="card-title">List Make Job</h4>
                                </div> 
                                <div class="col-6 text-right">
                                    <a href="<?= base_url('makejob/formAdd')?>" class="btn btn-primary btn-sm btn-rounded"><i class="fa fa-plus"></i> Add</a>
                                </div> 
                            </div>
                            <div class="table-responsive">
                              <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Job Name</th>
                                        <th>WH</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $num=1;
                                    foreach ($make_job as $data) : ?>
                                        <tr>
                                            <td><?= $num++; ?></td>
                                            <td><?= $data->job_name; ?></td>
                                            <td><?= $data->detail; ?></td>
                                            <td>
                                                <?php if($data->status>0) { ?>
                                                    <a href="<?= base_url('makejob/delete/'.$data->id_make_job);?>" class="tombol-hapus btn btn-sm btn-danger disabled"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                                <?php }else{ ?>
                                                 <a href="<?= base_url('makejob/delete/'.$data->id_make_job);?>" class="tombol-hapus btn btn-sm btn-danger"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                             <?php } ?>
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