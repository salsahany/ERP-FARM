<?php $this->load->view('_parts/header') ?>
<!-- PAGE TITLE -->
<div class="page-title">
    <h2><span class="fa fa-book"></span> Log Mutasi Stok Telur Harian</h2>
</div>
<!-- END PAGE TITLE -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <!-- STOCK CARDS -->
    <?php
    $card_config = [
        'TB' => ['label' => 'Telur Besar (TB)',  'icon' => 'fa-circle',    'color' => '#27ae60', 'bg' => '#eafaf1'],
        'TM' => ['label' => 'Telur Medium (TM)', 'icon' => 'fa-circle-o',  'color' => '#2980b9', 'bg' => '#ebf5fb'],
        'KS' => ['label' => 'Telur Kecil (KS)',  'icon' => 'fa-dot-circle-o', 'color' => '#f39c12', 'bg' => '#fef9e7'],
        'TR' => ['label' => 'Telur Retak (TR)',   'icon' => 'fa-chain-broken', 'color' => '#e74c3c', 'bg' => '#fdedec'],
    ];
    ?>
    <div class="row">
        <?php foreach ($card_config as $kode => $cfg):
            $stok = isset($stok_cards[$kode]) ? $stok_cards[$kode] : (object)['stok_akhir' => 0, 'tanggal' => '-', 'produksi_harian' => 0, 'penjualan_harian' => 0];
            $tgl_display = ($stok->tanggal && $stok->tanggal !== '-') ? date('d M Y', strtotime($stok->tanggal)) : '-';
        ?>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="panel panel-default" style="border-left: 5px solid <?= $cfg['color'] ?>; border-radius: 4px; overflow: hidden;">
                <div class="panel-body" style="background: <?= $cfg['bg'] ?>; padding: 15px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px;">
                        <span class="fa <?= $cfg['icon'] ?>" style="font-size: 28px; color: <?= $cfg['color'] ?>; margin-right: 12px;"></span>
                        <div>
                            <div style="font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px;"><?= $cfg['label'] ?></div>
                            <div style="font-size: 28px; font-weight: 700; color: <?= $cfg['color'] ?>; line-height: 1.1;">
                                <?= number_format($stok->stok_akhir, 0, ',', '.') ?>
                                <span style="font-size: 13px; font-weight: 400; color: #888;">butir</span>
                            </div>
                        </div>
                    </div>
                    <hr style="margin: 8px 0; border-color: rgba(0,0,0,0.08);">
                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: #555;">
                        <span><i class="fa fa-arrow-up" style="color:#27ae60;"></i> Masuk: <?= number_format($stok->produksi_harian, 0, ',', '.') ?></span>
                        <span><i class="fa fa-arrow-down" style="color:#e74c3c;"></i> Keluar: <?= number_format($stok->penjualan_harian, 0, ',', '.') ?></span>
                    </div>
                    <div style="font-size: 11px; color: #aaa; margin-top: 6px; text-align: right;">
                        <i class="fa fa-calendar"></i> <?= $tgl_display ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- END STOCK CARDS -->
    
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
