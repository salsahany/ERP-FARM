<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            
            <form action="<?php echo site_url('telur/ubah') ?>" method="post" class="form-horizontal">
                <input type="hidden" name="id_input" value="<?php echo $telur->id_input?>" />

                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Ubah Data</strong> Produksi Harian</h3>
                        <ul class="panel-controls">
                            <li><a href="<?php echo site_url('telur') ?>"><span class="fa fa-times"></span></a></li>
                        </ul>
                    </div>
                    <div class="panel-body">
                        <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="panel-body">                                                                        
                        
                        <div class="row">
                            
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Tanggal Input</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                            <input type="text" class="form-control datepicker" value="<?= $telur->tgl_input ?>" name="tgl_input">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Kandang</label>
                                    <div class="col-md-9">                                                                                            
                                        <select class="form-control select" name="id_kandang">
                                        <?php foreach ($kandangs as $kandang): ?>
                                            <option value="<?= $kandang->id_kandang ?>" <?php if($kandang->id_kandang == $telur->id_kandang) echo 'selected' ?>>
                                                <?= $kandang->nama_kandang ?>
                                            </option>
                                        <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Tanggal CI</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                            <input type="text" class="form-control datepicker" value="<?= $telur->tgl_ci ?>" name="tgl_ci">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Umur (Hari)</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="umur" value="<?= $telur->umur ?>" required/>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Jumlah Mati</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="mati" value="<?= $telur->mati ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Populasi Akhir</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="populasi" value="<?= $telur->populasi ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Pakan (Kg)</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="pakan" value="<?= $telur->pakan ?>" required/>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Sehat (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_sehat" value="<?= $telur->telur_sehat ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Cacat (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_cacat" value="<?= $telur->telur_cacat ?>" required/>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Medium (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_tm" value="<?= $telur->telur_tm ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Kecil (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_ks" value="<?= $telur->telur_ks ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Putih (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_putih" value="<?= $telur->telur_putih ?>" required/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Jumlah Telur</label>
                                    <div class="col-md-9">
                                        <input type="number" id="kalkulasi" class="form-control" name="kalkulasi_butir" value="<?= $telur->kalkulasi_butir ?>" readonly/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Obat / Vitamin</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="obat" value="<?= $telur->obat ?>"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">EST_FI</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="est_fi" value="<?= $telur->est_fi ?>"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Mandi</label>
                                    <div class="col-md-9">                                                                                            
                                        <select class="form-control select" name="mandi">
                                            <option value="YA" <?php if($telur->mandi == 'YA') echo 'selected' ?>>YA</option>
                                            <option value="TIDAK" <?php if($telur->mandi == 'TIDAK') echo 'selected' ?>>TIDAK</option>
                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="id_user" value="<?= $this->session->userdata('id_user') ?>" />

                            </div>
                            
                        </div>

                    </div>
                    <div class="panel-footer">
                        <button type="reset" class="btn btn-default">Bersihkan Form</button>
                        <button type="submit" class="btn btn-primary pull-right">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>                    
    
</div>
<?php $this->load->view('_parts/javascript')?>
<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-select.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-datepicker.js') ?>"></script>
<script type="text/javascript">
    function kalkulasiButir(){
        let num1 = document.getElementsByName("telur_sehat")[0].value;
        let num2 = document.getElementsByName("telur_cacat")[0].value;
        let num3 = document.getElementsByName("telur_putih")[0].value;
        let num4 = document.getElementsByName("telur_tm")[0].value;
        let num5 = document.getElementsByName("telur_ks")[0].value;
        let sum = Number(num1) + Number(num2) + Number(num3) + Number(num4) + Number(num5);
        document.getElementsByName("kalkulasi_butir")[0].value = sum;
    }
</script>
<?php $this->load->view('_parts/footer')?>