<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <form action="<?php echo site_url('harga_telur/edit/' . $harga->Tanggal_Berlaku . '/' . $harga->Jenis_Telur) ?>" method="post" class="form-horizontal">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Edit Harga Telur</h3>
                    </div>
                    <div class="panel-body">
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Tanggal Berlaku</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" value="<?php echo date('d-m-Y', strtotime($harga->Tanggal_Berlaku)) ?>" readonly>
                                <span class="help-block">Tanggal berlaku tidak dapat diubah</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Jenis Telur</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" value="<?php echo $harga->Jenis_Telur ?>" readonly>
                                <span class="help-block">Jenis telur tidak dapat diubah</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Satuan Jual</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" value="<?php echo $harga->Satuan_Jual ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Harga Satuan per Butir (Rp) <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="number" name="harga_satuan_butir" class="form-control" value="<?php echo $harga->Harga_Satuan_Butir ?>" min="0" step="0.01" required>
                                <span class="help-block">Masukkan harga per butir dalam rupiah</span>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <a href="<?php echo site_url('harga_telur') ?>" class="btn btn-default">Kembali</a>
                        <button type="submit" class="btn btn-primary pull-right">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('_parts/footer') ?>
