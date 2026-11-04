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
                                    <th>Total Harga</th>
                                    <th>Status Pembayaran</th>
                                    <th>Sisa Tagihan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($penjualan as $p): ?>
                                    <tr>
                                        <td><?php echo $p->tgl_penjualan ?></td>
                                        <td><?php echo htmlspecialchars($p->nama_pembeli) ?></td>
                                        <td><?php echo $p->jenis_telur ?></td>
                                        <td>
                                            <?php echo 'Rp ' . number_format($p->total_harga, 0, ',', '.') ?><br>
                                            <small class="text-muted"><?php echo $p->jumlah_butir ?> butir x <?php echo $p->harga_per_butir ?></small>
                                        </td>
                                        <td>
                                            <?php if ($p->status_pembayaran == 'Lunas'): ?>
                                                <span class="label label-success">Lunas</span>
                                            <?php else: ?>
                                                <span class="label label-danger">Hutang</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo 'Rp ' . number_format($p->sisa_tagihan, 0, ',', '.') ?></td>
                                        <td>
                                            <button type="button" class="btn btn-info btn-sm btn-riwayat" 
                                                    data-id="<?php echo $p->id_grosir ?>" 
                                                    data-nama="<?php echo htmlspecialchars($p->nama_pembeli) ?>"
                                                    data-sisa="<?php echo $p->sisa_tagihan ?>">
                                                <span class="fa fa-list"></span> Detail/Cicil
                                            </button>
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

<!-- Modal Cicilan Piutang -->
<div class="modal fade" id="modalCicilan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Tutup</span></button>
                <h4 class="modal-title" id="modalTitle">Riwayat Cicilan</h4>
            </div>
            <div class="modal-body">
                
                <!-- Table Riwayat -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tabelRiwayat">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tgl Pembayaran</th>
                                <th>Keterangan</th>
                                <th class="text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loaded via AJAX -->
                        </tbody>
                        <tfoot>
                            <tr style="font-weight:bold;">
                                <td colspan="3" class="text-right">Total Dibayar</td>
                                <td class="text-right" id="riwayatTotal">Rp 0</td>
                            </tr>
                            <tr style="font-weight:bold; color:#c0392b">
                                <td colspan="3" class="text-right">Sisa Tagihan</td>
                                <td class="text-right" id="riwayatSisa">Rp 0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                <!-- Form Tambah Cicilan -->
                <div id="formCicilanContainer">
                    <h5 style="color:#074e7a; font-weight:bold;">+ Tambah Pembayaran Cicilan</h5>
                    <form action="<?php echo site_url('penjualan_grosir/bayar_cicilan') ?>" method="post">
                        <input type="hidden" name="id_grosir" id="form_id_grosir">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Tgl Bayar</label>
                                <input type="date" name="tgl_pembayaran" class="form-control" value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label>Nominal Bayar (Rp)</label>
                                <input type="number" name="nominal_bayar" id="form_nominal" class="form-control" required>
                            </div>
                            <div class="col-md-5">
                                <label>Keterangan</label>
                                <div class="input-group">
                                    <input type="text" name="keterangan" class="form-control" placeholder="Catatan opsional...">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Simpan pembayaran ini?')">Simpan</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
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

        // Modal Handler
        $('.btn-riwayat').click(function(){
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var sisa = $(this).data('sisa');

            $('#modalTitle').text('Riwayat Piutang: ' + nama);
            $('#form_id_grosir').val(id);
            
            if(sisa > 0) {
                $('#formCicilanContainer').show();
                $('#form_nominal').attr('max', sisa).val(sisa);
            } else {
                $('#formCicilanContainer').hide();
            }

            // Load History
            $('#tabelRiwayat tbody').html('<tr><td colspan="4" class="text-center">Loading...</td></tr>');
            $.get('<?php echo site_url("penjualan_grosir/get_riwayat_cicilan_ajax/") ?>' + id, function(data){
                var html = '';
                var total = 0;
                if(data.length > 0){
                    for(var i=0; i<data.length; i++){
                        html += '<tr>';
                        html += '<td>'+(i+1)+'</td>';
                        html += '<td>'+data[i].tgl_pembayaran+'</td>';
                        html += '<td>'+data[i].keterangan+'</td>';
                        html += '<td class="text-right">Rp ' + parseInt(data[i].nominal_bayar).toLocaleString('id-ID') + '</td>';
                        html += '</tr>';
                        total += parseInt(data[i].nominal_bayar);
                    }
                } else {
                    html = '<tr><td colspan="4" class="text-center text-muted">Belum ada riwayat pembayaran.</td></tr>';
                }
                
                $('#tabelRiwayat tbody').html(html);
                $('#riwayatTotal').text('Rp ' + total.toLocaleString('id-ID'));
                $('#riwayatSisa').text('Rp ' + parseInt(sisa).toLocaleString('id-ID'));
            });

            $('#modalCicilan').modal('show');
        });
    });
</script>
<?php $this->load->view('_parts/footer') ?>