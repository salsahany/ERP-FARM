<?php $this->load->view('_parts/header') ?>
<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">
        <div class="col-md-12">

            <!-- START DEFAULT DATATABLE -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Penjualan Eceran</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('penjualan_eceran/add') ?>" data-toggle="tooltip" data-placement="top" title="Tambah Data"><span class="fa fa-plus"></span></a></li>
                        <li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span></a></li>
                        <li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
                        <li><a href="#" class="panel-remove"><span class="fa fa-times"></span></a></li>
                    </ul>
                </div>
                <div class="panel-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Total Normal (Rp)</th>
                                    <th>Total Retak (Rp)</th>
                                    <th>Total Medium (Rp)</th>
                                    <th>Total Kecil (Rp)</th>
                                    <th>Total Pcs Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($penjualan as $p): ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($p->tgl_penjualan)) ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->total_rp, 0, ',', '.') ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->total_retak_rp, 0, ',', '.') ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->total_tm_rp, 0, ',', '.') ?></td>
                                        <td><?php echo 'Rp ' . number_format($p->total_ks_rp, 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($p->total_pcs > 0): ?>
                                                <span data-toggle="tooltip" data-placement="left" title="N: <?= $p->pcs_normal ?> | R: <?= $p->pcs_retak ?> | TM: <?= $p->pcs_tm ?> | KS: <?= $p->pcs_ks ?>" style="cursor:help; border-bottom:1px dotted #000;">
                                                    <b><?php echo number_format($p->total_pcs, 0, ',', '.') ?></b> butir
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Tidak tercatat</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- END DEFAULT DATATABLE -->

        </div>
    </div>

</div>
<!-- END PAGE CONTENT WRAPPER -->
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
