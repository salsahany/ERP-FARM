<?php $this->load->view('_parts/header') ?>
<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

	<div class="row">
		<div class="col-md-12">
			<div class="card-header">
				<a href="<?php echo site_url('pakan_masuk') ?>"><i class="fa fa-arrow-left"></i> Kembali</a>
			</div>

			<form id="jvalidate" action="<?php echo base_url('pakan_masuk/tambah') ?>" method="post" class="form-horizontal">
				<div class="panel panel-default">
					<div class="panel-heading">
						<h3 class="panel-title"><strong>Tambah</strong> Data Pengeluaran</h3>
						<div class="panel-body">
							<?php date_default_timezone_set('Asia/Jakarta'); ?>
							<input type="hidden" class="form-control" value="<?= date('Y-m-d H:i:s'); ?>" name="tgl_update">


							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Tanggal</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-calendar"></span></span>
										<input type="text" class="form-control datepicker" value="<?= date('Y-m-d'); ?>" name="tgl_masuk">
									</div>
									<span class="help-block">Masukan tanggal pengeluaran</span>
								</div>
							</div>
							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Nama Barang</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
										<input type="text" class="form-control" name="merk" value="" required />
									</div>
									<span class="help-block">Masukan nama barang</span>
								</div>
							</div>

							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Supplier</label>
								<div class="col-md-6 col-xs-12">
									<select class="form-control select" name="id_supplier">
										<?php foreach ($suppliers as $supplier): ?>
											<option value="<?= $supplier->id_supplier ?>"><?= $supplier->nama ?></option>
										<?php endforeach; ?>
									</select>
									<span class="help-block">Pilih nama supplier</span>
								</div>
								<!-- <a href="#" class="btn btn-success btn-condensed" data-toggle="modal" data-target="#modal_input"><i class="fa fa-plus"></i></a> -->
								<a href="<?php echo site_url('pakan/tambah') ?>" class="btn btn-success btn-condensed"><i class="fa fa-plus"></i></a>
							</div>


							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Jumlah</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
										<input type="text" oninput="totalHarga()" class="form-control <?php echo form_error('jumlah') ? 'is-invalid' : '' ?>" name="jumlah" value="1" required />
									</div>
									<div class="invalid-feedback">
										<?php echo form_error('jumlah') ?>
									</div>
									<span class="help-block">Masukan jumlah pakan (Kg)</span>
								</div>
							</div>

							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Harga</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-dollar"></span></span>
										<input type="text" oninput="totalHarga()" class="form-control" name="harga" required />
									</div>
									<span class="help-block">Masukan harga pakan ayam</span>
								</div>
							</div>

							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Total Harga</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-calculator"></span></span>
										<input type="text" id="total" class="form-control" name="total_harga" readonly style="font-weight:bold; color:#074e7a;" />
									</div>
									<span class="help-block">Dihitung otomatis (Jumlah × Harga)</span>
								</div>
							</div>

							<div class="form-group">
								<label class="col-md-3 col-xs-12 control-label">Uang Muka / Dibayar (Rp)</label>
								<div class="col-md-6 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon"><span class="fa fa-credit-card"></span></span>
										<input type="number" class="form-control" name="jumlah_dibayar" id="jumlah_dibayar" placeholder="Kosongkan jika Hutang penuh, isi Total jika Lunas">
									</div>
									<span class="help-block text-danger">Jika nominal dibayar <b>kurang dari Total Harga</b>, status otomatis menjadi <b>HUTANG</b>.</span>
								</div>
							</div>

						</div>
						<div class="panel-footer">
							<button class="btn btn-default">Clear Form</button>
							<button class="btn btn-primary pull-right">Submit</button>
						</div>
					</div>
			</form>

		</div>
	</div>

</div>
<!-- END PAGE CONTENT WRAPPER -->
</div>
<!-- END PAGE CONTENT -->
</div>
<!-- END PAGE CONTAINER -->

<!-- MODALS -->
<!-- <div class="modal animated fadeIn" id="modal_input" tabindex="-1" role="dialog" aria-labelledby="smallModalHead" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title" id="smallModalHead">Input Data Merk</h4>
                    </div>                    
                    <form id="form_merk">
                    <div class="modal-body">
                            <div class="row">
                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Merk</label>
                                    <div class="col-md-6 col-xs-12">                                            
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                            <input type="text" class="form-control" name="merk" id="merk" required/>
                                        </div>        
                                        <span class="help-block">Masukan merk pakan ayam</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Supplier</label>
                                    <div class="col-md-6 col-xs-12">                                                                                                                                       
                                        <select class="form-control select" name="id_supplier" id="id_supplier">
                                        <?php foreach ($suppliers as $supplier): ?>
                                            <option value="<?= $supplier->id_supplier ?>"><?= $supplier->nama ?></option>
                                        <?php endforeach; ?>
                                        </select>                                   
                                        <span class="help-block">Masukan id supplier</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group">
                                    <label class="col-md-3 col-xs-12 control-label">Stok Tersedia</label>
                                    <div class="col-md-6 col-xs-12">                                            
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                            <input type="text" class="form-control <?php echo form_error('stok') ? 'is-invalid' : '' ?>" name="stok" id="stok" value="1" required/>
                                        </div>    
                                        <div class="invalid-feedback">
                                            <?php echo form_error('stok') ?>
                                        </div>                                          
                                        <span class="help-block">Masukan stok pakan yang tersedia (Kg)</span>
                                    </div>
                                </div>     
                            </div>               
                    </div> 
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="input_merk">Tambah</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div> -->

<?php $this->load->view('_parts/javascript') ?>
<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-select.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-datepicker.js') ?>"></script>
<script type="text/javascript">
	function totalHarga() {
		let num1 = document.getElementsByName("jumlah")[0].value;
		let num2 = document.getElementsByName("harga")[0].value;
		let sum = Number(num1) * Number(num2);
		document.getElementById("total").value = sum;
		
		let formatted = new Intl.NumberFormat('id-ID').format(sum);
		document.getElementById("jumlah_dibayar").setAttribute("placeholder", "Total: Rp " + formatted + " (Kosongkan jika ngutang penuh)");
	}

	//Tambah Merk
	// $('#input_merk').on('click',function(){
	//         var merk=$('#merk').val();
	//         var id_supplier=$('#id_supplier').val();
	//         var stok=$('#stok').val();
	//         $.ajax({
	//             type : "POST",
	//             url  : "<?php echo base_url('pakan/tambah') ?>",
	//             dataType : "JSON",
	//             data : {merk:merk , id_supplier:id_supplier, stok:stok},
	//             success: function(data){
	//                 $('[name="merk"]').val("");
	//                 $('[name="id_supplier"]').val("");
	//                 $('[name="stok"]').val("");
	//                 $('#modal_input').modal('hide');
	//                 // tampil_data_barang();
	//             }
	//         });
	//         return false;
	//     });
</script>
<?php $this->load->view('_parts/footer') ?>
