<?php $this->load->view('_parts/header') ?>
<!-- PAGE TITLE -->
<div class="page-title">
    <h2><span class="fa fa-book"></span> Log Mutasi Stok Telur Harian</h2>
</div>
<!-- END PAGE TITLE -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">
    
    <div class="row">
        <div class="col-md-12">

            <!-- START STOCK INFO -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Mutasi Harian</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('stok_telur/refresh') ?>" class="panel-refresh" title="Refresh Data Hari Ini"><span class="fa fa-refresh"></span></a></li>
                    </ul>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped datatable">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Telur</th>
                                    <th class="info">Stok Awal</th>
                                    <th class="success">Produksi (Masuk)</th>
                                    <th class="danger">Penjualan (Keluar)</th>
                                    <th class="warning">Stok Akhir</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><strong><?= date('d-m-Y', strtotime($log->tanggal)) ?></strong></td>
                                        <td><span class="label label-primary"><?= $log->jenis_telur ?></span></td>
                                        <td class="info"><?= number_format($log->stok_awal, 0, ',', '.') ?></td>
                                        <td class="success"><?= number_format($log->produksi_harian, 0, ',', '.') ?></td>
                                        <td class="danger"><?= number_format($log->penjualan_harian, 0, ',', '.') ?></td>
                                        <td class="warning" style="font-weight: bold;"><?= number_format($log->stok_akhir, 0, ',', '.') ?></td>
                                        <td><?= $log->satuan ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="alert alert-info" role="alert">
                        <span class="fa fa-info-circle"></span> 
                        <strong>Petunjuk:</strong> 
                        <ul>
                            <li><strong>Stok Awal:</strong> Saldo dari stok akhir hari sebelumnya.</li>
                            <li><strong>Produksi (Masuk):</strong> Dari input 'Produksi Harian' (Estimasi Telur Sehat).</li>
                            <li><strong>Penjualan (Keluar):</strong> Total penjualan Grosir (ikat x 300) + Eceran (Rp / Harga Butir).</li>
                            <li><strong>Stok Akhir:</strong> Stok Awal + Produksi - Penjualan.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- END STOCK INFO -->

        </div>
    </div>

</div>
<!-- END PAGE CONTENT WRAPPER -->
<?php $this->load->view('_parts/javascript') ?>
<?php $this->load->view('_parts/js_table') ?>
<?php $this->load->view('_parts/footer') ?>
