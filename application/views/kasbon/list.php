<?php $this->load->view('_parts/header')?>
 <!-- PAGE TITLE -->
    <div class="page-title">                    
        <h2><span class="fa fa-money"></span> Data Kasbon Karyawan</h2>
    </div>
    <!-- END PAGE TITLE -->                
    
    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        
        <div class="row">
            <div class="col-md-12">
                
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="card-header">
                             <a class="btn btn-primary" href="<?php echo site_url('kasbon/tambah') ?>"><i class="fa fa-plus"></i> Tambah Kasbon</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>Nama Pegawai</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Jumlah (Rp)</th>
                                        <th>Pembayaran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_kasbon as $k): ?>
                                    <tr>
                                        <td><?= $k->nama ?></td>
                                        <td><?= date('d-m-Y', strtotime($k->tanggal_pinjam)) ?></td>
                                        <td>Rp <?= number_format($k->jumlah_kasbon, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($k->pembayaran, 0, ',', '.') ?></td>
                                        <td>
                                            <?php if($k->status_potong == 'belum'): ?>
                                                <a href="javascript:void(0)" onclick="openPaymentModal('<?= $k->id_kasbon ?>', '<?= $k->nama ?>', '<?= $k->jumlah_kasbon ?>', '<?= $k->pembayaran ?>')" class="label label-danger">Belum Lunas</a>
                                            <?php else: ?>
                                                <span class="label label-success">Lunas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($k->status_potong == 'belum'): ?>
                                                <a onclick="deleteConfirm('<?php echo site_url('kasbon/hapus/'.$k->id_kasbon) ?>')"
                                                   href="#!" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Hapus</a>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fa fa-check"></i></span>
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

<script>
    function deleteConfirm(url){
        $('#btn-delete').attr('href', url);
        $('#deleteModal').modal();
    }

    function openPaymentModal(id, nama, total, paid) {
        $('#p_id_kasbon').val(id);
        $('#p_nama').text(nama);
        $('#p_total').text('Rp ' + parseInt(total).toLocaleString('id-ID'));
        $('#p_paid').text('Rp ' + parseInt(paid).toLocaleString('id-ID'));
        
        let sisa = total - paid;
        $('#p_sisa').text('Rp ' + sisa.toLocaleString('id-ID'));
        $('#input_jumlah_bayar').attr('max', sisa);
        $('#input_jumlah_bayar').val(sisa);

        // Fetch history
        $('#history_body').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');
        $.ajax({
            url: "<?= site_url('kasbon/get_history/') ?>" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                let html = '';
                if(data.history.length > 0) {
                    data.history.forEach((h, index) => {
                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${h.tanggal_pembayaran}</td>
                            <td>Rp ${parseInt(h.jumlah_pembayaran).toLocaleString('id-ID')}</td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="3" class="text-center">Belum ada riwayat pembayaran</td></tr>';
                }
                $('#history_body').html(html);
            }
        });

        $('#paymentModal').modal('show');
    }

    $('#formPayment').on('submit', function(e) {
        let bayar = parseInt($('#input_jumlah_bayar').val());
        let total = parseInt($('#p_total').text().replace(/[^0-9]/g, ''));
        let paid = parseInt($('#p_paid').text().replace(/[^0-9]/g, ''));
        let sisa = total - paid;

        if (bayar > sisa) {
            alert('Jumlah pembayaran tidak boleh melebihi sisa kasbon (Rp ' + sisa.toLocaleString('id-ID') + ')');
            e.preventDefault();
            return false;
        }
    });
</script> 

<!-- Modal Pelunasan -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Pelunasan Kasbon</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formPayment" action="<?= site_url('kasbon/bayar') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_kasbon" id="p_id_kasbon">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nama Pegawai:</strong> <br>
                            <span id="p_nama"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Total Kasbon:</strong> <br>
                            <span id="p_total"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Sudah Dibayar:</strong> <br>
                            <span id="p_paid" class="text-success"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Sisa Tagihan:</strong> <br>
                            <span id="p_sisa" class="text-danger"></span>
                        </div>
                    </div>

                    <hr>
                    <h5>Riwayat Pembayaran</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody id="history_body">
                            <!-- Data history will be loaded here -->
                        </tbody>
                    </table>

                    <hr>
                    <div class="form-group">
                        <label>Jumlah Pembayaran Baru (Rp)</label>
                        <input type="number" name="jumlah_bayar" id="input_jumlah_bayar" class="form-control" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view("_parts/modal") ?>
<?php $this->load->view('_parts/footer')?> 
