<?php $geturl = $this->input->get(); @$d = $geturl['d']; ?>
<div class="container-fluid mt-3">
   <div class="row page-titles mx-0">
    <div class="col p-md-0">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
            <li class="breadcrumb-item active"><a href="<?= base_url('report');?>">Usage Detail</a></li>
        </ol>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Report Usage Detail
                        <?php $url_export = "startDate=".@date('Y-m-d H:i:s', strtotime($_GET['startDate']))."&endDate=".@date('Y-m-d H:i:s', strtotime($_GET['endDate']));?>
                        <?php
                        if($d == 'u'){ ?>
                            <button type="button" class="btn btn-success float-right" data-toggle="popover" title="Pemberitahuan" data-content="Silahkan pilih tanggal awal dan akhir!"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Export to Excel</button>
                        <?php }else{?>
                            <a href="<?= base_url('report/export?'.$url_export);?>" class="btn btn-success float-right"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Export to Excel</a>
                        <?php } ?>
                    </h4>
                    <div class="basic-form">
                        <form action="<?= base_url('Report')?>" method="get">
                            <div class="row mb-3 mt-4">
                                <div class="col">
                                    <label>Choose Equipment</label>
                                    <select class="form-control" name="equipt">
                                        <option selected value="Not">Choose...</option>
                                        <?php
                                        foreach ($equipment as $e) : ?>
                                            <option value="<?= $e->name; ?>"><?= $e->name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <label>Choose Job</label>
                                    <select class="form-control" name="job">
                                        <option selected disabled>Choose...</option>
                                        <?php
                                        foreach ($job as $j) : ?>
                                            <option value="<?= $j->job_name; ?>"><?= $j->job_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">

                                <div class="col-4">
                                    <label class="">Start Date</label>
                                    <div class="input-group">
                                     <input type="datetime-local" name="startDate" class="form-control" value="<?= @$_GET['startDate']; ?>">
                                 </div>
                             </div>

                             <div class="col-4">
                                <label class="">End Date</label>
                                <div class="input-group">
                                    <input type="datetime-local" name="endDate" class="form-control" value="<?= @$_GET['endDate']?>">
                                </div>
                            </div>

                            <div class="col-4">
                                <label class="">Choose Operator</label>
                                <div class="input-group">
                                    <select class="form-control" name="opr">
                                     <option selected disabled>Choose...</option>
                                     <?php
                                     foreach ($operator as $opr) : ?>
                                        <option value="<?= $opr->name; ?>"><?= $opr->name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <button type="submit" name="btnReport" class="btn btn-dark">Search data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<div class="row">
    <div class="col-12">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Result Usage Detail</h4>
                    <div class="table-responsive">
                      <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>TANGGAL</th>
                                <th>UNIT</th>
                                <th>JOB DESCRIPTION</th>
                                <th>START</th>
                                <th>END</th>
                                <th>DURATION</th>
                                <th>OPERATOR</th>
                                <th align="center" colspan="2">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $num=1;  $totalJam = 0; $totalDetik = 0; $selisih =0;
                            foreach ($resultFindBy as $row) : ?>
                                <!-- Modal -->
                                <div class="modal fade" id="edwaktu<?=substr($row->idehm, 12,13);?>">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Time Job <?= $row->job_description; ?></h5>
                                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="<?= base_url('report/revTime/'); ?>" method="post">
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Start</label>
                                                        <div class="col-sm-10">
                                                            <input type="datetime-local" name="befstartTime" class="form-control" value="<?= date('Y-m-d H:i:s', strtotime($row->tanggal)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Stop</label>
                                                        <div class="col-sm-10">
                                                            <input type="datetime-local" name="befstopTime" class="form-control" value="<?= date('Y-m-d H:i:s', strtotime($row->stop_job)); ?>">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="idehm" value="<?= $row->idehm; ?>">
                                                    <input type="hidden" name="startDate" value="<?= date('Y-m-d H:i:s', strtotime(@$_GET['startDate'])); ?>">
                                                    <input type="hidden" name="endDate" value="<?= date('Y-m-d H:i:s', strtotime(@$_GET['endDate'])); ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                    <button type="submit" name="btnUpdateTime" class="btn btn-primary">Save</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <tr>
                                        <td><?= $num++; ?></td>
                                        <td><?= date('d-m-Y', strtotime($row->tanggal)); ?></td>
                                        <td><?= $row->loader; ?></td>
                                        <td><?= $row->job_description; ?></td>
                                        <td><?= date('H:i:s', strtotime($row->start_job)); ?></td>
                                        <td><?= date('H:i:s', strtotime($row->stop_job)); ?></td>
                                        <td><?= $row->usage_total; ?></td>
                                        <td><?= $row->nama_operator; ?></td>
                                        <?php
                                        if($d !="u"){ ?>
                                            <td>
                                                <a class="tombol-hapus" href="<?= base_url('report/dlt?id='.$row->idehm.'&'.$url_export);?>">
                                                    <i class="fa fa-lg fa-trash text-danger"></i>
                                                </a>
                                            </td>  
                                            <td>
                                                <a type="button" data-toggle="modal" data-target="#edwaktu<?=substr($row->idehm, 12,13);?>"><i class="fa fa-pencil text-primary" aria-hidden="true"></i></a>
                                            </td>
                                        <?php }else{ ?>
                                            <td align="center"><i class="fa fa-eject text-center text-danger" aria-hidden="true"></i></td>
                                        <?php } ?>
                                    </tr>
                                    <?php
                                    $awal = strtotime($row->start_job);
                                    $akhir = strtotime($row->stop_job);
                                    $selisih = $akhir-$awal;
                                    $totalDetik += $selisih;
                                endforeach; ?>
                            </tbody>
                            <tfoot>
                                <th colspan="5"></th>
                                <th>Grand Total</th>
                                <th>
                                    <?php
                                    $jam   = floor($totalDetik / (60 * 60));
                                    $menit = $totalDetik - ( $jam * (60 * 60) );
                                    $detik = $totalDetik % 60;
                                    echo $jam."H ".floor($menit/60)."M ".$detik."D";
                                    ?>
                                </th>
                                <th></th>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>

            <!-- #/ container -->