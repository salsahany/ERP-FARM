<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Pengeluaran Operasional</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('pengeluaran/add') ?>" class="btn btn-info"><span class="fa fa-plus"></span> Tambah Data</a></li>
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
                                    <th>Nama Barang</th>
                                    <th>Supplier</th>
                                    <th>Qty</th>
                                    <th>Harga (Rp)</th>
                                    <th>Total (Rp)</th>
                                    <th>Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pengeluaran as $p): ?>
                                <tr>
                                    <td><?php echo $p->tgl_pengeluaran ?></td>
                                    <td><?php echo $p->nama_barang ?></td>
                                    <td><?php echo $p->nama_supplier ? $p->nama_supplier : '-' ?></td>
                                    <td><?php echo $p->qty ?></td>
                                    <td><?php echo number_format($p->harga_satuan, 0, ',', '.') ?></td>
                                    <td><?php echo number_format($p->nominal, 0, ',', '.') ?></td>
                                    <td><span class="label label-info"><?php echo $p->kategori ?></span></td>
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
