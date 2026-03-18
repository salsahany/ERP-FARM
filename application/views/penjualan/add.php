<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <form action="<?php echo site_url('penjualan/add') ?>" method="post" class="form-horizontal">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Tambah Penjualan</h3>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Tanggal</label>
                            <div class="col-md-9">
                                <input type="date" name="tgl_penjualan" class="form-control" value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Jenis Penjualan</label>
                            <div class="col-md-9">
                                <select name="jenis_penjualan" class="form-control">
                                    <option value="Grosir">Grosir</option>
                                    <option value="Eceran">Eceran</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Nama Pembeli</label>
                            <div class="col-md-9">
                                <input type="text" name="nama_pembeli" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Jumlah (Kg)</label>
                            <div class="col-md-9">
                                <input type="number" step="0.01" name="jumlah_kg" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Harga per Kg</label>
                            <div class="col-md-9">
                                <input type="number" name="harga_per_kg" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary pull-right">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('_parts/footer') ?>
