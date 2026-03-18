<?php $this->load->view('_parts/header')?>
 <!-- PAGE TITLE -->
    <div class="page-title">                    
        <h2><span class="fa fa-money"></span> Penggajian Karyawan Mingguan</h2>
    </div>
    <!-- END PAGE TITLE -->                
    
    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?php echo $this->session->flashdata('success'); ?>
        </div>
        <?php $this->session->unset_userdata('success'); ?>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $this->session->flashdata('error'); ?>
        </div>
        <?php $this->session->unset_userdata('error'); ?>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-12">
                
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Daftar Gaji Pegawai</h3>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table id="gaji" class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Casbon</th>
                                        <th>Total Gaji</th>
                                        <th>Penerimaan</th>
                                        <th>Status</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_gaji as $pg): ?>
                                    <tr>
                                        <td><?= isset($pg->nama) ? $pg->nama : $pg->nama_pegawai // Handling potential alias ?></td>
                                        <td><?= isset($pg->jabatan) ? $pg->jabatan : '-' ?></td>
                                        <td>Rp <?= number_format($pg->total_kasbon_display, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($pg->gaji_pokok_display, 0, ',', '.') ?></td>
                                        <td>
                                            <strong>Rp <?= number_format($pg->gaji_bersih_display, 0, ',', '.') ?></strong>
                                        </td>
                                        <td>
                                            <?php if($pg->status_bayar == 'sudah'): ?>
                                                <span class="label label-success">Lunas</span>
                                            <?php else: ?>
                                                <span class="label label-danger">Belum</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $pg->tanggal_bayar ? date('d-m-Y H:i', strtotime($pg->tanggal_bayar)) : '-' ?>
                                        </td>
                                        <td>
                                            <?php if($pg->status_bayar == 'belum'): ?>
                                                <a onclick="paymentConfirm('<?php echo site_url('gaji/bayar/'.$pg->id_pegawai) ?>')"
                                                   href="#!" class="btn btn-primary btn-sm"><i class="fa fa-credit-card"></i> Proses Bayar</a>
                                            <?php else: ?>
                                                <button class="btn btn-success btn-sm" disabled><i class="fa fa-check"></i> Sudah Bayar</button>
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

<!-- Reusing modal for confirmation if generic, or adding custom one -->
<!-- Let's assume using a simple JS confirm or the existing modal logic adapted -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Pembayaran</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">Apakah Anda yakin ingin memproses pembayaran gaji ini? Kasbon akan otomatis dipotong.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
        <a id="btn-pay" class="btn btn-primary" href="#">Bayar</a>
      </div>
    </div>
  </div>
</div>



<!-- Edit Gaji Modal -->
<script>
    function paymentConfirm(url){
        $('#btn-pay').attr('href', url);
        $('#paymentModal').modal();
    }
    
    $(document).ready(function(){
        // Auto hide alert after 3 seconds
        setTimeout(function() {
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove(); 
            });
        }, 3000);
    });
</script> 

<?php $this->load->view('_parts/footer')?> 
