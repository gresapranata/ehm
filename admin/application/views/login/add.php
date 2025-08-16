                                     <div class="row page-titles mx-0">
                                        <div class="col p-md-0">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('home');?>">Dashboard</a></li>
                                                <li class="breadcrumb-item active"><a href="<?= base_url('barang');?>">Data Barang</a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h4 class="card-title">Tambah Item Barang</h4>
                                                        <div class="basic-form">
                                                            <form method="post" action="<?php echo base_url('barang/add'); ?>">
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Kode Barang</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control <?php echo form_error('kobar') ? 'is-invalid':'' ?>" placeholder="Kode barang" name="kobar" id="ko_barang">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('kobar') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Nama Barang</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" class="form-control <?php echo form_error('nabar') ? 'is-invalid':'' ?>" placeholder="Nama barang" name="nabar" id="nama_barang">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('nabar') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Suplier</label>
                                                                    <div class="col-sm-10">
                                                                        <select name="supplier" id="supplier" class="form-control <?php echo form_error('supplier') ? 'is-invalid':'' ?>">
                                                                            <option value="" selected readonly>--Pilih--</option
                                                                            >
                                                                            <?php
                                                                            foreach ($supplier as $F) :
                                                                                ?>
                                                                                <option value="<?= $F->nama_sup; ?>"><?= $F->nama_sup; ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('supplier') ?>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Kategori Barang</label>
                                                                    <div class="col-sm-10">
                                                                        <select name="kategori" id="kategori" class="form-control <?php echo form_error('kategori') ? 'is-invalid':'' ?>">
                                                                            <option value="" selected readonly>--Pilih--</option
                                                                            >
                                                                            <?php
                                                                            foreach ($kategori as $fetchkategori) :
                                                                                ?>
                                                                                <option value="<?= $fetchkategori->namakategori; ?>"><?= $fetchkategori->namakategori; ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('kategori') ?>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Satuan Barang</label>
                                                                    <div class="col-sm-10">
                                                                        <select name="satuan" id="satuan" class="form-control <?php echo form_error('satuan') ? 'is-invalid':'' ?>">
                                                                            <option value="" selected readonly>--Pilih--</option>
                                                                            <?php
                                                                            foreach ($satuan as $fetchsatuan) :
                                                                                ?>
                                                                                <option value="<?= $fetchsatuan->namasatuan; ?>"><?= $fetchsatuan->namasatuan; ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('satuan') ?>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Harga Pokok</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="number" class="form-control <?php echo form_error('harpok') ? 'is-invalid':'' ?>" placeholder="Harga pokok barang" name="harpok" id="har_pok">
                                                                    </div>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo form_error('harpok') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Harga Eceran</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="number" class="form-control <?php echo form_error('harcer') ? 'is-invalid':'' ?>" placeholder="Harga eceran barang" name="harcer" id="har_cer">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('harcer') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Harga Grosir</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="number" class="form-control <?php echo form_error('hargo') ? 'is-invalid':'' ?>" placeholder="Harga grosir barang" name="hargo" id="har_go">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('hargo') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Minimal Stok</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="number" class="form-control <?php echo form_error('minimalstok') ? 'is-invalid':'' ?>" placeholder="Minimal stok barang" name="minimalstok" id="minimal_stok">
                                                                        <div class="invalid-feedback">
                                                                            <?php echo form_error('minimalstok') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <div class="col-sm-10">
                                                                        <button type="submit" class="btn btn-dark">Simpan Data</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>