<?php $this->load->view('_parts/header')?>
 <!-- PAGE TITLE -->
    <div class="page-title">                    
        <h2><span class="fa fa-money"></span> Data Kasbon Karyawan</h2>
    </div>
    <!-- END PAGE TITLE -->                
    
    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        
        <div class="row">
            <div class="col-md-12">
                
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="card-header">
                             <a class="btn btn-primary" href="<?php echo site_url('kasbon/tambah') ?>"><i class="fa fa-plus"></i> Tambah Kasbon</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Nama Pegawai</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Jumlah (Rp)</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_kasbon as $k): ?>
                                    <tr>
                                        <td><?= $k->nama ?></td>
                                        <td><?= date('d-m-Y', strtotime($k->tanggal_pinjam)) ?></td>
                                        <td>Rp <?= number_format($k->jumlah_kasbon, 0, ',', '.') ?></td>
                                        <td>
                                            <?php if($k->status_potong == 'belum'): ?>
                                                <span class="label label-danger">Belum Lunas</span>
                                            <?php else: ?>
                                                <span class="label label-success">Lunas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($k->status_potong == 'belum'): ?>
                                                <a onclick="deleteConfirm('<?php echo site_url('kasbon/hapus/'.$k->id_kasbon) ?>')"
                                                   href="#!" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Hapus</a>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fa fa-check"></i></span>
                                            <?php endif; ?>
                                        </td>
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
    <!-- END PAGE CONTENT WRAPPER -->
</div>            
<!-- END PAGE CONTENT -->
</div>
<!-- END PAGE CONTAINER -->    
<?php $this->load->view('_parts/javascript')?>
<?php $this->load->view('_parts/js_table')?>

<script>
    function deleteConfirm(url){
        $('#btn-delete').attr('href', url);
        $('#deleteModal').modal();
    }
</script> 
<?php $this->load->view("_parts/modal") ?>
<?php $this->load->view('_parts/footer')?> 
