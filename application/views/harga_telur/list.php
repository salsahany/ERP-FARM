<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Harga Telur Per Hari</h3>
                    <ul class="panel-controls">
                        <li><a href="<?php echo site_url('harga_telur/add') ?>" title="Tambah Data"><span class="fa fa-plus"></span></a></li>
                        <li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
                    </ul>
                </div>
                <div class="panel-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table datatable table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal Berlaku</th>
                                    <th>Jenis Telur</th>
                                    <th>Satuan Jual</th>
                                    <th>Harga Satuan (Rp)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($harga as $h): ?>
                                <tr>
                                    <td><?php echo date('d-m-Y', strtotime($h->Tanggal_Berlaku)) ?></td>
                                    <td><?php echo $h->Jenis_Telur ?></td>
                                    <td><?php echo $h->Satuan_Jual ?></td>
                                    <td><?php echo 'Rp ' . number_format($h->Harga_Satuan_Butir, 0, ',', '.') ?></td>
                                    <td>
                                        <a href="<?php echo site_url('harga_telur/edit/' . $h->Tanggal_Berlaku . '/' . $h->Jenis_Telur) ?>" class="btn btn-warning btn-xs" title="Edit">
                                            <span class="fa fa-pencil"></span>
                                        </a>
                                        <a href="<?php echo site_url('harga_telur/delete/' . $h->Tanggal_Berlaku . '/' . $h->Jenis_Telur) ?>" class="btn btn-danger btn-xs" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <span class="fa fa-trash"></span>
                                        </a>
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
<?php $this->load->view('_parts/javascript') ?>
<?php $this->load->view('_parts/js_table') ?>
<script type="text/javascript">
    $(document).ready(function() {
        // Auto fade out flashdata alerts after 3 seconds
        setTimeout(function() {
            $(".alert").fadeOut(1000, function(){
                $(this).remove();
            });
        }, 3000);
    });
</script>
<?php $this->load->view('_parts/footer') ?>
