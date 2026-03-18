<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <form action="<?php echo site_url('harga_telur/add') ?>" method="post" class="form-horizontal">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Tambah Harga Telur</h3>
                    </div>
                    <div class="panel-body">
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Tanggal Berlaku <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="date" name="tanggal_berlaku" class="form-control" value="<?php echo date('Y-m-d') ?>" required>
                                <span class="help-block">Tanggal berlakunya harga telur</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Jenis Telur <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select name="jenis_telur" class="form-control" required>
                                    <option value="">-- Pilih Jenis Telur --</option>
                                    <option value="TB">TB (Telur Besar)</option>
                                    <option value="TM">TM (Telur Medium)</option>
                                    <option value="KS">KS (Telur Kecil/Super)</option>
                                    <option value="TE">TE (Telur Extra)</option>
                                    <option value="TR">TR (Telur Retak)</option>
                                </select>
                                <span class="help-block">Pilih jenis telur yang akan diinput harganya</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Satuan Jual</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" value="Butir" readonly>
                                <span class="help-block">Satuan jual default adalah per butir</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="col-md-3 control-label">Harga Satuan per Butir (Rp) <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="number" name="harga_satuan_butir" class="form-control" placeholder="Contoh: 1500" min="0" step="0.01" required>
                                <span class="help-block">Masukkan harga per butir dalam rupiah</span>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <a href="<?php echo site_url('harga_telur') ?>" class="btn btn-default">Kembali</a>
                        <button type="submit" class="btn btn-primary pull-right">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('_parts/footer') ?>
