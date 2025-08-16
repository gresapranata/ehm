            <div class="container-fluid mt-3">
<!--                 <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-1">
                            <div class="card-body">
                                <h3 class="card-title text-white">Total Barang</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"></h2>
                                    <p class="text-white mb-0">Jan - March 2019</p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-shopping-cart"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-2">
                            <div class="card-body">
                                <h3 class="card-title text-white">Net Profit</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white">$ 8541</h2>
                                    <p class="text-white mb-0">Jan - March 2019</p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-money"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-3">
                            <div class="card-body">
                                <h3 class="card-title text-white">Supplier</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white">4565</h2>
                                    <p class="text-white mb-0">Jan - March 2019</p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-users"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-4">
                            <div class="card-body">
                                <h3 class="card-title text-white">Stok Barang</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white">99%</h2>
                                    <p class="text-white mb-0">Jan - March 2019</p>
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-heart"></i></span>
                            </div>
                        </div>
                    </div>
                </div> -->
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
                                <h4 class="card-title">Data Operator Aktif</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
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
                                                <td><?= $row->tanggal." -> ".$row->start_job; ?></td>
                                                <td class="text-red">
                                                    <?php
                                                    $awal = strtotime($row->tanggal."".$row->start_job);
                                                    $akhir = strtotime(date('d-m-Y H:i:s'));
                                                    $selisih = $akhir-$awal;
                                                    $jam   = floor($selisih / (60 * 60));
                                                    $menit = $selisih - ( $jam * (60 * 60) );
                                                    $detik = $selisih % 60;
                                                    echo $jam .  'H, ' . floor( $menit / 60 ) . 'M, ' . $detik . 'D';
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('home/editAutoEhm/'.$row->idehm);?>" class="btn btn-danger btn-sm"><i class="fa fa-clock-o"></i> Auto Stop</a>
                                                </td>
                                                <td>
                                                     <a 
                                                 href="javascript:;"
                                                 data-id="<?php echo $row->idehm; ?>"
                                                 data-toggle="modal" data-target="#edit-data">
                                                 <button  data-toggle="modal" data-target="#ubah-data" class="btn btn-primary btn-sm"><i class="fa fa-unlock" aria-hidden="true"></i> Stop Manual</button>
                                                    </a>
                                                </td>
                                                <!--<td>-->
                                                    <!--<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalStopEhm"><i class="fa fa-unlock" aria-hidden="true"></i> Stop Manual</button>-->
                                                <!--</td>-->
                                            </tr>
                                            <!-- Modal -->
                                     <div class="modal fade" id="edit-data">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Stop EHM manual</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="<?= base_url('home/editManualEhm'); ?>" method="post">
                                                        <input class="form-control" type="hidden" name="idehm" id="idehm">

                                                        <div class="row form-material">
                                                            <div class="col-md-6">
                                                                <label class="m-t-20">Tanggal</label>
                                                                <input type="text" name="tanggal_akhir" class="form-control" placeholder="" id="mdate">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="m-t-20">Time</label>
                                                                <input name="stop_job" class="form-control" id="timepicker" placeholder="Check time">
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                        <button type="submit" name="btnEditEhmManual" class="btn btn-primary">Update</button>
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