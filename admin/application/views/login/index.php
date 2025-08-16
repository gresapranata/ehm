            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="<?= base_url('barang');?>">Daftar Barang</a></li>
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
                                    <h4 class="card-title">Daftar Barang</h4>
                                </div> 
                                <div class="col-6 text-right">
                                    <a href="<?= base_url('barang/formAdd')?>" class="btn btn-primary btn-sm btn-rounded"><i class="fa fa-plus"></i> Tambah</a>
                                </div> 
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover zero-configuration">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Supplier</th>
                                            <th>Harga Pokok</th>
                                            <th>Stok/Satuan</th>
                                            <th>Kategori</th>
                                            <th align="center">Edit</th>
                                            <th align="center">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $num=1;
                                        foreach ($barang as $dataBarang) : ?>
                                            <tr>
                                                <td><?= $num++; ?></td>
                                                <td><?= $dataBarang->kodebarang; ?></td>
                                                <td><?= $dataBarang->namabarang; ?></td>
                                                <td><?= $dataBarang->nama_sup; ?></td>
                                                <td><?= "Rp".number_format($dataBarang->hargapokok); ?></td>
                                                <td><?= $dataBarang->stok." (".$dataBarang->satuan.")"; ?></td>
                                                <td><?= $dataBarang->kategori; ?></td>
                                                <td align="center"><a href="<?= base_url('barang/edit/'.$dataBarang->idbarang);?>"><i class="fa fa-lg fa-pencil text-primary"></a></td>
                                                    <td align="center"><a href="<?= base_url('barang/delete/'.$dataBarang->idbarang);?>" class="tombol-hapus"><i class="fa fa-lg fa-trash text-danger"></a></td>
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