<?php $this->load->view('_parts/header') ?>
<!-- PAGE CONTENT WRAPPER -->
 <div class="page-content-wrap">
                
                <div class="row">
                    <div class="col-md-12">
                    <div class="card-header">
						<a href="<?php echo site_url('kasbon') ?>"><i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                    <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                    <?php endif; ?>
                        <form action="<?php base_url('kasbon/tambah') ?>" method="post" class="form-horizontal">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><strong>Tambah</strong> Kasbon</h3>
                            <div class="panel-body">      

                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Pegawai</label>
                                    <div class="col-md-6 col-xs-12">                                            
                                        <select class="form-control select" name="id_pegawai" required>
                                            <option value="">-- Pilih Pegawai --</option>
                                            <?php foreach($pegawai_list as $p): ?>
                                                <option value="<?= $p->id_pegawai ?>"><?= $p->nama ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block">Pilih pegawai yang meminjam</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Tanggal</label>
                                    <div class="col-md-6 col-xs-12">                                            
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                            <input type="date" class="form-control" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required/>
                                        </div>        
                                        <span class="help-block">Tanggal kasbon</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Jumlah (Rp)</label>
                                    <div class="col-md-6 col-xs-12">                                            
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-money"></span></span>
                                            <input type="number" class="form-control" name="jumlah_kasbon" required/>
                                        </div>        
                                        <span class="help-block">Masukan nominal kasbon</span>
                                    </div>
                                </div>

                            </div>
                            <div class="panel-footer">
                                <button class="btn btn-default" type="reset">Clear Form</button>                                    
                                <button class="btn btn-primary pull-right">Simpan</button>
                            </div>
                        </div>
                        </form>
                        
                    </div>
                </div>                    
                
            </div>
            <!-- END PAGE CONTENT WRAPPER -->                                                
        </div>            
        <!-- END PAGE CONTENT -->
    </div>
    <!-- END PAGE CONTAINER -->

    <?php $this->load->view('_parts/javascript')?>
    <?php $this->load->view('_parts/footer')?> 
