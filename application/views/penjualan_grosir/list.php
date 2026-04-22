<?php $this->load->view('_parts/header') ?>

<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Penjualan Grosir</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('penjualan_grosir/add') ?>" title="Tambah Data"><span class="fa fa-plus"></span></a></li>
                        <li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
                    </ul>
                </div>
                
                <div class="panel-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table datatable table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Pembeli</th>
                                    <th>Jenis Telur</th>
                                    <th>Jumlah (Butir)</th>
                                    <th>Harga/Butir</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($penjualan as $p): ?>
                                    <tr>
                                        <td><?php echo $p->tgl_penjualan ?></td>
                                        <td><?php echo $p->nama_pembeli ?></td>
                                        <td><?php echo $p->jenis_telur ?></td>
                                        <td><?php echo $p->jumlah_butir ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->harga_per_butir, 0, ',', '.') ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->total_harga, 0, ',', '.') ?></td>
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

<?php $this->load->view('_parts/javascript') ?>
<?php $this->load->view('_parts/js_table') ?>
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            $(".alert").fadeOut(1000, function(){
                $(this).remove();
            });
        }, 3000);
    });
</script>
<?php $this->load->view('_parts/footer') ?>