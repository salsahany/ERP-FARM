<?php $this->load->view('_parts/header') ?>
<!-- PAGE TITLE -->
<div class="page-title">
	<h2><span class="fa fa-arrow-circle-o-left"></span> Data Pengeluaran</h2>
</div>
<!-- END PAGE TITLE -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

	<div class="row">
		<div class="col-md-12">
		
			<?php if ($this->session->flashdata('success')): ?>
				<div class="alert alert-success" role="alert">
					<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
					<?php echo $this->session->flashdata('success'); ?>
				</div>
			<?php endif; ?>
			
			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger" role="alert">
					<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
					<?php echo $this->session->flashdata('error'); ?>
				</div>
			<?php endif; ?>

			<!-- START DATATABLE EXPORT -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="card-header">
						<a class="btn btn-success btn-condensed" href="<?php echo site_url('pakan_masuk/tambah') ?>"><i class="fa fa-plus"></i> Tambah Data</a>
						<a class="btn btn-info btn-condensed" href="<?php echo site_url('pakan_masuk/laporan') ?>"><i class="fa fa-book"></i> Laporan Pengeluaran</a>
					</div>
					<div class="btn-group pull-right">
						<button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
						<ul class="dropdown-menu">
							<li class="divider"></li>
							<li><a href="#" onClick="$('#pakan_masuk').tableExport({type:'csv',escape:'false'});"><img src='<?php echo base_url('img/icons/csv.png') ?>' width="24" /> CSV</a></li>
							<li class="divider"></li>
							<li><a href="#" onClick="$('#pakan_masuk').tableExport({type:'excel',escape:'false'});"><img src='<?php echo base_url('img/icons/xls.png') ?>' width="24" /> XLS</a></li>
							<li class="divider"></li>
							<li><a href="#" onClick="$('#pakan_masuk').tableExport({type:'pdf',escape:'false'});"><img src='<?php echo base_url('img/icons/pdf.png') ?>' width="24" /> PDF</a></li>
						</ul>
					</div>

				</div>
				<?php date_default_timezone_set('Asia/Jakarta'); ?>
				<div class="panel-body">
					<div class="table-responsive">
						<table id="pakan_masuk" class="table datatable">
							<thead>
									<th>Tanggal Masuk</th>
									<th>Nama Barang</th>
									<th>Nama Supplier</th>
									<th>Total Harga</th>
									<th>Status Pembayaran</th>
									<th>Sisa Tagihan</th>
									<th class="aksi">Aksi</th>
								</tr>
							</thead>
							<tbody id="show_data">
								<?php foreach ($pakan_masuk as $pakan): ?>

									<tr>
										<td><?= $pakan->tgl_masuk ?></td>
										<td><?= $pakan->merk ?></td>
										<td><?= $pakan->nama ?></td>
										<td>
											<?= "Rp" . number_format($pakan->total_harga, 0, '', '.') ?><br>
											<small class="text-muted"><?= $pakan->jumlah ?> Kg x <?= "Rp" . number_format($pakan->harga, 0, '', '.') ?></small>
										</td>
										<td>
											<?php if ($pakan->status_pembayaran == 'Lunas'): ?>
												<span class="label label-success">Lunas</span>
											<?php else: ?>
												<span class="label label-danger">Hutang</span>
											<?php endif; ?>
										</td>
										<td><?= "Rp " . number_format($pakan->sisa_tagihan, 0, ',', '.') ?></td>
										<td width="250">
											<button type="button" class="btn btn-info btn-sm btn-riwayat" 
                                                    data-id="<?php echo $pakan->id_input ?>" 
                                                    data-nama="<?php echo htmlspecialchars($pakan->nama) ?>"
                                                    data-sisa="<?php echo $pakan->sisa_tagihan ?>">
                                                <span class="fa fa-list"></span> Detail/Cicil
                                            </button>

											<?php $tglIn = $pakan->tgl_masuk;
											$tglNow = date('Y-m-d');
											if ($tglIn == $tglNow): ?>
												<a href="<?php echo site_url('pakan_masuk/ubah/' . $pakan->id_input) ?>"
													class="btn btn-small"><i class="fa fa-edit"></i> Ubah</a>
												<a onclick="deleteConfirm('<?php echo site_url('pakan_masuk/hapus/' . $pakan->id_input) ?>')"
													href="#!" class="btn btn-small text-danger"><i class="fa fa-trash"></i> Hapus</a>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- END DATATABLE EXPORT -->

		</div>
	</div>

</div>
<!-- END PAGE CONTENT WRAPPER -->
</div>
<!-- END PAGE CONTENT -->
</div>
<!-- END PAGE CONTAINER -->
<?php $this->load->view('_parts/javascript') ?>
<?php $this->load->view('_parts/js_table') ?>
<script>
	if ($(".datatable").length > 0) {
		$(".datatable").dataTable({
			order: [
				[0, 'desc']
			]
		});
		$(".datatable").on('page.dt', function() {
			onresize(100);
		});
	}

	function deleteConfirm(url) {
		$('#btn-delete').attr('href', url);
		$('#deleteModal').modal();
	}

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

		$('#modalTitle').text('Riwayat Hutang Supplier: ' + nama);
		$('#form_id_input').val(id);
		
		if(sisa > 0) {
			$('#formCicilanContainer').show();
			$('#form_nominal').attr('max', sisa).val(sisa);
		} else {
			$('#formCicilanContainer').hide();
		}

		// Load History
		$('#tabelRiwayat tbody').html('<tr><td colspan="4" class="text-center">Loading...</td></tr>');
		$.get('<?php echo site_url("pakan_masuk/get_riwayat_cicilan_ajax/") ?>' + id, function(data){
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
                    <form action="<?php echo site_url('pakan_masuk/bayar_cicilan') ?>" method="post">
                        <input type="hidden" name="id_input" id="form_id_input">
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

<!-- Logout Delete Confirmation-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Apakah Anda yakin?</h5>
				<button class="close" type="button" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">Data yang dihapus tidak akan bisa dikembalikan.</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-dismiss="modal">Kembali</button>
				<a id="btn-delete" class="btn btn-danger" href="#">Hapus</a>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('_parts/footer') ?>
