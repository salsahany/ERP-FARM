<?php $this->load->view('_parts/header') ?>
<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">
        <div class="col-md-12">

            <form class="form-horizontal" action="<?php echo site_url('penjualan_grosir/add') ?>" method="post" enctype="multipart/form-data">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Tambah</strong> Penjualan Grosir</h3>
                        <ul class="panel-controls">
                            <li><a href="#" class="panel-remove"><span class="fa fa-times"></span></a></li>
                        </ul>
                    </div>
                    <div class="panel-body">
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Tanggal Penjualan</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                    <input type="date" class="form-control" name="tgl_penjualan" value="<?php echo date('Y-m-d') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Nama Pembeli</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-user"></span></span>
                                    <input type="text" class="form-control" name="nama_pembeli" placeholder="Nama Pembeli" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Jenis Telur</label>
                            <div class="col-md-6 col-xs-12">
                                <select class="form-control" name="jenis_telur" required>
                                    <option value="TB">TB (Telur Besar)</option>
                                    <option value="TM">TM (Telur Medium)</option>
                                    <option value="KS">KS (Telur Kecil)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Jumlah (Ikat)</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-cubes"></span></span>
                                    <input type="number" class="form-control" name="jumlah_ikat" placeholder="Jumlah Ikat" required>
                                </div>
                                <span class="help-block">1 Ikat = 300 Butir</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Harga per Butir (Rp)</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-money"></span></span>
                                    <input type="number" class="form-control" name="harga_per_butir" placeholder="Contoh: 1500" required>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="panel-footer">
                        <button class="btn btn-default">Clear Form</button>
                        <button class="btn btn-primary pull-right">Simpan</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

</div>
<!-- END PAGE CONTENT WRAPPER -->

<?php $this->load->view('_parts/javascript') ?>

<script type="text/javascript">
$(document).ready(function() {
    // Confirm JS is running
    alert("Sistem Otomatisasi Harga Siap! Silahkan pilih Tanggal atau Jenis Telur."); 

    // Listen for changes on Date or Egg Type
    $('input[name="tgl_penjualan"], select[name="jenis_telur"]').change(function() {
        var tgl = $('input[name="tgl_penjualan"]').val();
        var jenis = $('select[name="jenis_telur"]').val(); // TB, TM, KS

        console.log('Triggered: Date=' + tgl + ', Type=' + jenis);

        if(tgl && jenis) {
            // alert("Sedang mengambil harga...");
            $.ajax({
                url: '<?= site_url("penjualan_grosir/get_harga_ajax") ?>',
                type: 'GET',
                data: {
                    tanggal: tgl,
                    jenis: jenis
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Response:', response);
                    if (response.harga && response.harga > 0) {
                        $('input[name="harga_per_butir"]').val(response.harga);
                        // alert("Harga ditemukan: Rp " + response.harga);
                        /* Add Highlight Effect */
                         $('input[name="harga_per_butir"]').css('background-color', '#d4edda').animate({backgroundColor: '#ffffff'}, 1000);
                    } else {
                        console.log('No price found or zero.');
                        // alert("Harga tidak tersedia untuk tanggal/jenis ini. Mengambil harga terakhir...");
                        // If logic allows fallbacks, response should have handled it.
                        // If 0 returned, it means truly no price found even in fallback.
                        $('input[name="harga_per_butir"]').val('');
                        $('input[name="harga_per_butir"]').attr('placeholder', 'Harga Manual (Data Kosong)');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    alert("Gagal mengambil harga: " + error + "\nStatus: " + status);
                }
            });
        }
    });
    
    // Trigger once on load
    $('select[name="jenis_telur"]').trigger('change');
});
</script>

<?php $this->load->view('_parts/footer') ?>
