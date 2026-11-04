<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Penjualan</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('penjualan/add') ?>" class="btn btn-info"><span class="fa fa-plus"></span> Tambah Data</a></li>
                    </ul>
                </div>
                <div class="panel-body">
                    <?php if ($this->session->flashdata('message')): ?>
                        <div class="alert alert-success"><?php echo $this->session->flashdata('message'); ?></div>
                    <?php endif; ?>
                    <table class="table table-bordered datatable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Pembeli</th>
                                <th>Jumlah (Kg)</th>
                                <th>Harga/Kg</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penjualan as $p): ?>
                            <tr>
                                <td><?php echo $p->tgl_penjualan ?></td>
                                <td><?php echo $p->jenis_penjualan ?></td>
                                <td><?php echo $p->nama_pembeli ?></td>
                                <td><?php echo $p->jumlah_kg ?></td>
                                <td><?php echo number_format($p->harga_per_kg) ?></td>
                                <td><?php echo number_format($p->total_harga) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('_parts/javascript') ?>
<?php $this->load->view('_parts/js_table') ?>
<?php $this->load->view('_parts/footer') ?>
