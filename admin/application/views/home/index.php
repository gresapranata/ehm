            <div class="container-fluid mt-3">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-1">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total EHM</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?= $countEHM; ?></h2>
                                    <p class="text-white mb-0"><?= date('d M Y'); ?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-clock-o"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-2">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total Job Aktif</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?= $countAssigment; ?></h2>
                                    <p class="text-white mb-0"><?= date('d M Y'); ?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-bell-o"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-3">
                            <div class="card-body">
                                <h3 class="card-title text-white">User</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?= $countUser; ?></h2>
                                    <p class="text-white mb-0"><?= date('d M Y'); ?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-users"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-4">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total List Job</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?= $countListJob; ?></h2>
                                    <p class="text-white mb-0"><?= date('d M Y'); ?></p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-file-archive-o"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- operator sedang aktif -->
                <div class="row">
                    <div class="col-12">
                        <div class="col-12">
                           <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>

                           <?php if($this->session->flashdata('flash')) : ?>
                            <!-- <?php echo $this->session->flashdata('flash'); ?> -->
                        <?php endif; ?>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">
                                    <?php
                                        if($ikonOperatorAktif > 0){ ?>
                                            Data Operator Aktif<i class="fa fa-circle text-success ikonoperatoraktif" aria-hidden="true"></i>
                                        <?php }else{
                                            echo "Data Operator Aktif";
                                        }
                                    ?>
                                </h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Job</th>
                                                <th>Unit</th>
                                                <th>WH</th>
                                                <th>Start Job</th>
                                                <th>Duration</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $num=1; foreach ($operator as $row) :

                                            // $jam_stop = strtotime('2024-01-30 07:43:24');
                                            // $selisih  = $jam_stop - $jam_start;
                                            ?>
                                            <tr>
                                                <td><?= $num++; ?></td>
                                                <td><?= $row->nama_operator; ?></td>
                                                <td><?= $row->job_description; ?></td>
                                                <td><?= $row->loader; ?></td>
                                                <td><?= $row->warehouse; ?></td>
                                                <td><?= date('H:i:s', strtotime($row->start_job)); ?></td>
                                                <td class="text-red">
                                                    <?php
                                                    $awal = strtotime($row->tanggal);
                                                    $akhir = strtotime(date('Y-m-d H:i:s'));
                                                    $selisih = $akhir-$awal;
                                                    $jam   = floor($selisih / (60 * 60));
                                                    $menit = $selisih - ( $jam * (60 * 60) );
                                                    $detik = $selisih % 60;
                                                    echo $jam .  'H, ' . floor( $menit / 60 ) . 'M, ' . $detik . 'D';
                                                    ?>
                                                </td>
    <!--                                                 <td>
                                                        <a href="<?= base_url('home/editAutoEhm/'.$row->idehm);?>" class="btn btn-danger btn-sm"><i class="fa fa-clock-o"></i> Auto Stop</a>
                                                    </td> -->
                                                    <td>
                                                     <a 
                                                     href="javascript:;"
                                                     data-id="<?php echo $row->idehm; ?>"
                                                     data-toggle="modal" data-target="#edit-data<?php echo $row->idehm; ?>">
                                                     <button  data-toggle="modal" data-target="#ubah-data" class="btn btn-primary"><i class="fa fa-unlock" aria-hidden="true"></i> Stop</button>
                                                 </a>
                                             </td>
                                             <!--<td>-->
                                                <!--<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalStopEhm"><i class="fa fa-unlock" aria-hidden="true"></i> Stop Manual</button>-->
                                                <!--</td>-->
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="edit-data<?php echo $row->idehm; ?>">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Stop EHM</h5>
                                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= base_url('home/editManualEhm'); ?>" method="post">
                                                                <input class="form-control" type="hidden" name="idehm" id="idehm" value="<?php echo $row->idehm; ?>">

                                                                <div class="row form-material">
                                                                    <div class="col-md">
                                                                        <label class="m-t-20">Tanggal</label>
                                                                        <input type="datetime-local" name="stop_time" class="form-control" placeholder="" required>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer">
                                                                <a href="<?= base_url('home/editAutoEhm/'.$row->idehm);?>" class="btn btn-danger"><i class="fa fa-clock-o"></i> Stop Sistem</a>
                                                                <button type="submit" name="btnEditEhmManual" class="btn btn-primary">Stop Manual</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- akhir operator sedang aktif -->
        </div>
            <!-- #/ container -->