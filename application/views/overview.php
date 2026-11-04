<?php $this->load->view('_parts/header') ?>
<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

	<!-- START KPI WIDGETS (HDP & FCR) -->
	<div class="row">
		<div class="col-md-6">
			<div class="widget widget-success widget-item-icon" style="background:#27ae60;">
				<div class="widget-item-left">
					<span class="fa fa-line-chart" style="color:white;"></span>
				</div>
				<div class="widget-data" style="color:white;">
					<div class="widget-int num-count">
						<?= isset($avg_kpi->avg_hdp) ? number_format($avg_kpi->avg_hdp, 2) : '0' ?> %
					</div>
					<div class="widget-title">Average HDP (Hen Day Production)</div>
					<div class="widget-subtitle" style="color:#e8f8f5;">Rata-rata 7 Hari Terakhir</div>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="widget widget-info widget-item-icon" style="background:#2980b9;">
				<div class="widget-item-left">
					<span class="fa fa-balance-scale" style="color:white;"></span>
				</div>
				<div class="widget-data" style="color:white;">
					<div class="widget-int num-count">
						<?= isset($avg_kpi->avg_fcr) ? number_format($avg_kpi->avg_fcr, 2) : '0' ?>
					</div>
					<div class="widget-title">Average FCR (Feed Conversion Ratio)</div>
					<div class="widget-subtitle" style="color:#ebf5fb;">Rata-rata 7 Hari Terakhir (Ideal: < 2.0)</div>
				</div>
			</div>
		</div>
	</div>
	<!-- END KPI WIDGETS -->

	<!-- START WIDGETS -->
	<div class="row">
		<div class="col-md-3">

			<!-- START WIDGET SLIDER -->
			<div class="widget widget-default widget-carousel">
				<div class="owl-carousel" id="owl-example">
					<div>
						<?php foreach ($total_ayam as $total): ?>
							<div class="widget-title">Total Ayam</div>
							<div class="widget-subtitle"><?= $total->tgl_update ?></div>
							<div class="widget-int"><?= $total->jumlah . ' Ekor' ?></div>
						<?php endforeach; ?>
					</div>
					<div>
						<?php foreach ($total_kandang as $total): ?>
							<div class="widget-title">Total Kandang</div>
							<div class="widget-subtitle"><?= ' Kapasitas ' . '<b>' . $total->kapasitas . '</b>' . ' Ekor' ?></div>
							<div class="widget-int"><?= $total->jumlah . ' Kandang' ?></div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="widget-controls">
					<a href="#" class="widget-control-right widget-remove" data-toggle="tooltip" data-placement="top" title="Remove Widget"><span class="fa fa-times"></span></a>
				</div>
			</div>
			<!-- END WIDGET SLIDER -->
		</div>
		<!-- START WIDGET SLIDER -->
		<div class="col-md-3">
			<div class="widget widget-default widget-carousel">
				<div class="owl-carousel" id="owl-example">
					<div>
						<?php foreach ($data_telur as $telur): ?>
							<div class="widget-title">Stok Berat Telur</div>
							<div class="widget-subtitle">Berat Telur</div>
							<div class="widget-int"><?= $telur->berat . ' Kg' ?></div>
						<?php endforeach; ?>
					</div>
					<div>
						<?php foreach ($data_telur as $telur): ?>
							<div class="widget-title">Jumlah Telur</div>
							<div class="widget-subtitle">Jumlah Telur Sehat</div>
							<div class="widget-int"><?= $telur->jumlah . ' Butir' ?></div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="widget-controls">
					<a href="#" class="widget-control-right widget-remove" data-toggle="tooltip" data-placement="top" title="Remove Widget"><span class="fa fa-times"></span></a>
				</div>
			</div>
		</div>
		<!-- START WIDGET SLIDER -->
		<div class="col-md-6">
			<div class="widget widget-default widget-carousel">
				<div class="owl-carousel" id="owl-example">
					<?php foreach ($data_ayam as $ayam): ?>
						<div>
							<div class="widget-default widget-item-icon" onclick="location.href='<?php echo site_url('ayam') ?>';">
								<div class="widget-item-left">
									<div class="widget-int"><img src="<?= base_url('assets/uploads/ayam/') . $ayam->foto ?>" height="100" alt="<?= $ayam->jenis ?>" title="<?= $ayam->jenis ?>"></div>
								</div>
								<div class="widget-data">
									<div class="widget-int num-count"><?= $ayam->jumlah ?> Ekor</div>
									<div class="widget-title"><?= $ayam->jenis ?></div>
									<div class="widget-subtitle">Di peternakan</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="widget-controls">
					<a href="#" class="widget-control-right widget-remove" data-toggle="tooltip" data-placement="top" title="Remove Widget"><span class="fa fa-times"></span></a>
				</div>
			</div>
		</div>
		<!-- END WIDGET SLIDER -->
	</div>
	<!-- END WIDGETS -->
	<div class="col-md-3">

		<!-- START WIDGET PEGAWAI -->
		<div class="widget widget-default widget-item-icon" onclick="location.href='<?php echo site_url('pegawai') ?>';">
			<div class="widget-item-left">
				<span class="fa fa-user"></span>
			</div>
			<div class="widget-data">
				<div class="widget-int num-count"><?= $jml_pegawai ?></div>
				<div class="widget-title">Pegawai</div>
				<div class="widget-subtitle">Di peternakan</div>
			</div>
			<div class="widget-controls">
				<a href="#" class="widget-control-right widget-remove" data-toggle="tooltip" data-placement="top" title="Remove Widget"><span class="fa fa-times"></span></a>
			</div>
		</div>
		<!-- END WIDGET PEGAWAI -->

	</div> 

	<div class="col-md-3">

		<!-- START WIDGET SUPPLIER -->
		<div class="widget widget-default widget-item-icon" onclick="location.href='<?php echo site_url('supplier') ?>';">
			<div class="widget-item-left">
				<span class="fa fa-users"></span>
			</div>
			<div class="widget-data">
				<div class="widget-int num-count"><?= $jml_supplier ?></div>
				<div class="widget-title">Supplier Terdaftar</div>
				<div class="widget-subtitle">Di sistem ini</div>
			</div>
			<div class="widget-controls">
				<a href="#" class="widget-control-right widget-remove" data-toggle="tooltip" data-placement="top" title="Remove Widget"><span class="fa fa-times"></span></a>
			</div>
		</div>
		<!-- END WIDGET SUPPLIER -->

	</div>
	<div class="col-md-3">
		<a href="<?php echo site_url('pakan') ?>" class="tile tile-default">
			<?php foreach ($stok_pakan as $stok): ?>
				<?= $stok->jml_stok . ' Kg' ?>
				<p>Stok Pakan</p>
				<div class="informer informer-primary"><?= $stok->tgl_update ?></div>
				<div class="informer informer-warning dir-tr"><span class="fa fa-bitbucket"></span></div>
			<?php endforeach; ?>
		</a>
	</div>
	<div class="col-md-3">
		<a href="<?php echo site_url('vitamin') ?>" class="tile tile-default">
			<?php foreach ($stok_vitamin as $stok): ?>
				<?= $stok->jml_stok . ' Pcs' ?>
				<p>Stok Vitamin</p>
				<div class="informer informer-primary"><?= $stok->tgl_update ?></div>
				<div class="informer informer-info dir-tr"><span class="fa fa-bitbucket"></span></div>
			<?php endforeach; ?>
		</a>
	</div>
</div>
<div class="row">
	<div class="col-md-6">

		<!-- START Grafik Jumlah (Kg) Telur Harian -->
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="panel-title-box">
					<h3>Grafik Telur Harian</h3>
					<span>Jumlah Telur Harian /Kg</span>
				</div>
				<ul class="panel-controls" style="margin-top: 2px;">
					<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
					<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
						<ul class="dropdown-menu">
							<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
							<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
						</ul>
					</li>
				</ul>
			</div>
			<div class="panel-body padding-0">
				<div class="chart-holder" id="chart_telur_jumlah" style="height: 300px;"></div>
			</div>
		</div>
		<!-- END Grafik Jumlah (Kg) Telur Harian -->

	</div>

	<div class="col-md-6">

		<!-- START KALKULASI TELUR HARIAN -->
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="panel-title-box">
					<h3>Kalkulasi Telur Harian</h3>
					<span>Telur Sehat X Telur Cacat</span>
				</div>
				<ul class="panel-controls" style="margin-top: 2px;">
					<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
					<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
						<ul class="dropdown-menu">
							<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
							<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
						</ul>
					</li>
				</ul>
			</div>
			<div class="panel-body padding-0">
				<div class="chart-holder" id="kalkulasi_telur" style="height: 300px;"></div>
			</div>
		</div>
		<!-- END KALKULASI TELUR HARIAN -->

	</div>
	<div class="row">
		<div class="col-md-6">

			<!-- START Grafik Pakan Masuk -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="panel-title-box">
						<h3>Grafik Pengeluaran</h3>
						<span>Jumlah Pengeluaran</span>
					</div>
					<ul class="panel-controls" style="margin-top: 2px;">
						<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
						<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
							<ul class="dropdown-menu">
								<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
								<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
							</ul>
						</li>
					</ul>
				</div>
				<div class="panel-body padding-0">
					<div class="chart-holder" id="chart_pakan_masuk" style="height: 250px;"></div>
				</div>
			</div>
			<!-- END Grafik Pakan Masuk -->

		</div>
		<div class="col-md-6">

			<!-- START Grafik Pakan Keluar -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="panel-title-box">
						<h3>Grafik Pemberian Pakan Harian</h3>
						<span>Jumlah Pakan Harian</span>
					</div>
					<ul class="panel-controls" style="margin-top: 2px;">
						<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
						<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
							<ul class="dropdown-menu">
								<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
								<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
							</ul>
						</li>
					</ul>
				</div>
				<div class="panel-body padding-0">
					<div class="chart-holder" id="chart_pakan_harian" style="height: 250px;"></div>
				</div>
			</div>
			<!-- END Grafik Pakan Keluar -->

		</div>
	</div>
	<div class="row">
		<div class="col-md-6">

			<!-- START Grafik Ayam Masuk -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="panel-title-box">
						<h3>Grafik Pembelian Ayam</h3>
						<span>Jumlah Ayam Masuk</span>
					</div>
					<ul class="panel-controls" style="margin-top: 2px;">
						<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
						<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
							<ul class="dropdown-menu">
								<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
								<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
							</ul>
						</li>
					</ul>
				</div>
				<div class="panel-body padding-0">
					<div class="chart-holder" id="chart_ayam_masuk" style="height: 250px;"></div>
				</div>
			</div>
			<!-- END Grafik Ayam Masuk -->

		</div>
		<div class="col-md-6">

			<!-- START Grafik Ayam Mati -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="panel-title-box">
						<h3>Grafik Ayam Mati</h3>
						<span>Jumlah Ayam Mati</span>
					</div>
					<ul class="panel-controls" style="margin-top: 2px;">
						<li><a href="#" class="panel-fullscreen"><span class="fa fa-expand"></span></a></li>
						<li><a href="#" class="panel-refresh"><span class="fa fa-refresh"></span></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-cog"></span></a>
							<ul class="dropdown-menu">
								<li><a href="#" class="panel-collapse"><span class="fa fa-angle-down"></span> Collapse</a></li>
								<li><a href="#" class="panel-remove"><span class="fa fa-times"></span> Remove</a></li>
							</ul>
						</li>
					</ul>
				</div>
				<div class="panel-body padding-0">
					<div class="chart-holder" id="chart_ayam_mati" style="height: 250px;"></div>
				</div>
			</div>
			<!-- END Grafik Ayam Mati -->

		</div>
	</div>
</div>
    
    <!-- NEW GRAPHS ROW 1 -->
    <div class="row">
        <div class="col-md-6">
            <!-- Grafik Harga Telur -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title-box">
                        <h3>Tren Harga Telur</h3>
                        <span>Telur Besar (TB) vs Telur Medium (TM)</span>
                    </div>
                </div>
                <div class="panel-body padding-0">
                    <div class="chart-holder" id="chart_harga_telur" style="height: 250px;"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <!-- Grafik Penjualan -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title-box">
                        <h3>Tren Penjualan</h3>
                        <span>Grosir vs Eceran (Rp)</span>
                    </div>
                </div>
                <div class="panel-body padding-0">
                    <div class="chart-holder" id="chart_penjualan" style="height: 250px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- NEW GRAPHS ROW 2 -->
    <div class="row">
        <div class="col-md-6">
            <!-- Grafik Pengeluaran -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title-box">
                        <h3>Tren Pengeluaran</h3>
                        <span>Total Pengeluaran Harian</span>
                    </div>
                </div>
                <div class="panel-body padding-0">
                    <div class="chart-holder" id="chart_pengeluaran" style="height: 250px;"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <!-- Komposisi Pengeluaran -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title-box">
                        <h3>Komposisi Pengeluaran</h3>
                        <span>Berdasarkan Kategori</span>
                    </div>
                </div>
                <div class="panel-body padding-0">
                    <div class="chart-holder" id="chart_komposisi_pengeluaran" style="height: 250px;"></div>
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
<?php $this->load->view('_parts/javascript') ?>
<script type="text/javascript" src="<?php echo base_url('js/plugins/morris/morris.min.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/morris/raphael-min.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/owl/owl.carousel.min.js') ?>"></script>
<script>
	/* Line telur harian chart */
	var dataTelurHarian = <?php echo $jml_telur_harian; ?>;
	if(dataTelurHarian && dataTelurHarian.length > 0) {
		Morris.Line({
			element: 'chart_telur_jumlah',
			data: dataTelurHarian,
			xkey: 'tgl_input',
			ykeys: ['jumlah', 'kalkulasi_butir'],
			labels: ['Jumlah', 'Kalkulasi Telur'],
			resize: true,
			hideHover: true,
			xLabels: 'day',
			gridTextSize: '10px',
			lineColors: ['#3FBAE4', '#33414E'],
			gridLineColor: '#E5E5E5'
		});
	}

	/* Line ayam mati chart */
	var dataAyamMati = <?php echo $jml_ayam_mati; ?>;
	if(dataAyamMati && dataAyamMati.length > 0) {
		Morris.Line({
			element: 'chart_ayam_mati',
			data: dataAyamMati,
			xkey: 'tgl_mati',
			ykeys: ['jumlah'],
			labels: ['Jumlah'],
			resize: true,
			hideHover: true,
			xLabels: 'day',
			gridTextSize: '10px',
			lineColors: ['#3FBAE4', '#33414E'],
			gridLineColor: '#E5E5E5'
		});
	}

	/* Line ayam masuk chart */
	var dataAyamMasuk = <?php echo $jml_ayam_masuk; ?>;
	if(dataAyamMasuk && dataAyamMasuk.length > 0) {
		Morris.Line({
			element: 'chart_ayam_masuk',
			data: dataAyamMasuk,
			xkey: 'tgl_masuk',
			ykeys: ['jumlah'],
			labels: ['Jumlah'],
			resize: true,
			hideHover: true,
			xLabels: 'day',
			gridTextSize: '10px',
			lineColors: ['#3FBAE4', '#33414E'],
			gridLineColor: '#E5E5E5'
		});
	}

	/* Line pakan masuk chart */
	var dataPakanMasuk = <?php echo $jml_pakan_masuk; ?>;
	if(dataPakanMasuk && dataPakanMasuk.length > 0) {
		Morris.Line({
			element: 'chart_pakan_masuk',
			data: dataPakanMasuk,
			xkey: 'tgl_masuk',
			ykeys: ['total_harga'],
			labels: ['Total Harga (Rp)'],
			resize: true,
			hideHover: true,
			xLabels: 'day',
			gridTextSize: '10px',
			lineColors: ['#3FBAE4', '#33414E'],
			gridLineColor: '#E5E5E5'
		});
	}

	/* Line pakan harian chart */
	var dataPakanHarian = <?php echo $jml_pakan_harian; ?>;
	if(dataPakanHarian && dataPakanHarian.length > 0) {
		Morris.Line({
			element: 'chart_pakan_harian',
			data: dataPakanHarian,
			xkey: 'tgl_input',
			ykeys: ['jml_harian'],
			labels: ['Jumlah'],
			resize: true,
			hideHover: true,
			xLabels: 'day',
			gridTextSize: '10px',
			lineColors: ['#3FBAE4', '#33414E'],
			gridLineColor: '#E5E5E5'
		});
	}

	/* Bar kalkulasi telur chart */
	var dataKalkulasiTelur = <?php echo $kalkulasi_telur_harian; ?>;
	if(dataKalkulasiTelur && dataKalkulasiTelur.length > 0) {
		Morris.Bar({
			element: 'kalkulasi_telur',
			data: dataKalkulasiTelur,
			xkey: 'tgl_input',
			ykeys: ['telur_sehat', 'telur_cacat', 'telur_putih'],
			labels: ['Telur Sehat', 'Telur Cacat', 'Telur Putih'],
			barColors: ['#33414E', '#3FBAE4'],
			gridTextSize: '10px',
			hideHover: true,
			resize: true,
			gridLineColor: '#E5E5E5'
		});
	}
	/* END Bar dashboard chart */

    /* Chart Harga Telur */
    var dataHargaTelur = <?php echo $trend_harga_telur; ?>;
    if($("#chart_harga_telur").length > 0 && dataHargaTelur && dataHargaTelur.length > 0){
        Morris.Line({
            element: 'chart_harga_telur',
            data: dataHargaTelur,
            xkey: 'tgl_update',
            ykeys: ['harga_tb', 'harga_tm'],
            labels: ['Harga TB (Telur Besar)', 'Harga TM (Telur Medium)'],
            resize: true,
            hideHover: true,
            xLabels: 'day',
            lineColors: ['#33414E', '#3FBAE4'],
            gridLineColor: '#E5E5E5'
        });
    }

    /* Chart Penjualan */
    var dataPenjualan = <?php echo $trend_penjualan; ?>;
    if($("#chart_penjualan").length > 0 && dataPenjualan && dataPenjualan.length > 0){
        Morris.Area({
            element: 'chart_penjualan',
            data: dataPenjualan,
            xkey: 'tgl_penjualan',
            ykeys: ['grosir', 'eceran'],
            labels: ['Grosir', 'Eceran'],
            resize: true,
            hideHover: true,
            xLabels: 'day',
            lineColors: ['#95b75d', '#3FBAE4'],
            gridLineColor: '#E5E5E5'
        });
    }

    /* Chart Pengeluaran */
    var dataPengeluaran = <?php echo $trend_pengeluaran; ?>;
    if($("#chart_pengeluaran").length > 0 && dataPengeluaran && dataPengeluaran.length > 0){
        Morris.Line({
            element: 'chart_pengeluaran',
            data: dataPengeluaran,
            xkey: 'tgl_pengeluaran',
            ykeys: ['total'],
            labels: ['Total Pengeluaran'],
            resize: true,
            hideHover: true,
            xLabels: 'day',
            lineColors: ['#E04B4A'],
            gridLineColor: '#E5E5E5'
        });
    }

    /* Chart Komposisi Pengeluaran */
    var dataKomposisiPengeluaran = <?php echo $komposisi_pengeluaran; ?>;
    if($("#chart_komposisi_pengeluaran").length > 0 && dataKomposisiPengeluaran && dataKomposisiPengeluaran.length > 0){
        Morris.Donut({
            element: 'chart_komposisi_pengeluaran',
            data: dataKomposisiPengeluaran,
            colors: ['#33414E', '#3FBAE4', '#FEA223', '#95b75d', '#E04B4A', '#B64645'],
            resize: true
        });
    }
</script>
<?php $this->load->view('_parts/footer') ?>
