<!DOCTYPE html>
<html lang="en">

<head>
	<!-- META SECTION -->
	<title><?= $title ?></title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	
	<!-- META TAGS UNTUK MENCEGAH CACHING -->
	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />

	<link rel="icon" href="<?= base_url('favicon.ico') ?>" type="image/x-icon" />
	<!-- END META SECTION -->
	<!-- CSS INCLUDE -->
	<link rel="stylesheet" type="text/css" id="theme" href="<?php echo base_url('css/theme-default.css') ?>" />
	<!-- CSS MANUAL KAMU -->
	<style>
		.page-sidebar {
			background-color: #074e7aff !important;
		}

		.x-navigation {
			background-color: #074e7aff !important;
		}

		.xn-profile {
			background-color: #074e7aff !important;
		}

		/* ========================================
		   LOADING OVERLAY - Performance Optimization
		   ======================================== */
		#loading-overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(0, 0, 0, 0.7);
			display: none;
			align-items: center;
			justify-content: center;
			z-index: 9999;
			transition: opacity 0.3s ease;
		}

		#loading-overlay.active {
			display: flex;
		}

		.loading-content {
			text-align: center;
		}

		.spinner {
			width: 50px;
			height: 50px;
			border: 5px solid #f3f3f3;
			border-top: 5px solid #3498db;
			border-radius: 50%;
			animation: spin 1s linear infinite;
			margin: 0 auto;
		}

		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}

		.loading-text {
			color: white;
			margin-top: 20px;
			font-size: 16px;
			font-weight: 500;
		}

		/* ========================================
		   RESPONSIVE FIXES
		   ======================================== */
		.widget .widget-int.num-count, .widget .widget-int {
			word-wrap: break-word;
			overflow-wrap: break-word;
			font-size: clamp(16px, 4vw, 24px) !important;
			line-height: 1.2 !important;
		}
		
		@media (max-width: 1024px) {
			.x-navigation.x-navigation-horizontal {
				z-index: 1000;
			}
			.x-navigation li.xn-icon-button {
				display: block;
			}
			.page-sidebar {
				z-index: 1001;
			}
			/* Pastikan menu samping bisa di-scroll di HP HANYA saat dibuka */
			.page-sidebar .x-navigation.x-navigation-open {
				max-height: 100vh !important;
				overflow-y: auto !important;
				padding-bottom: 50px !important;
			}
			/* Perbaiki ukuran widget angka di HP */
			.widget .widget-int {
				font-size: 18px !important;
				word-wrap: break-word !important;
			}
			.widget .widget-title {
				font-size: 12px !important;
			}
		}
	</style>
	<!-- EOF CSS INCLUDE -->
</head>

<body>
	<!-- LOADING OVERLAY -->
	<div id="loading-overlay">
		<div class="loading-content">
			<div class="spinner"></div>
			<div class="loading-text">Memuat data...</div>
		</div>
	</div>
	
	<!-- START PAGE CONTAINER -->
	<div class="page-container">

		<!-- START PAGE SIDEBAR -->
		<div class="page-sidebar">
			<!-- START X-NAVIGATION -->
			<ul class="x-navigation">
				<li class="xn-logo ">
					<a href="#" class="x-navigation-control" style="color: white; font-size: 24px; text-align: center; line-height: 50px;"><span class="fa fa-bars"></span></a>
				</li>
				<li class="xn-profile">
					<a href="#" class="profile-mini">
						<img src="<?php echo base_url('assets/images/users/avatar.jpg') ?>" alt="John Doe" />
					</a>
					<div class="profile">
						<div class="profile-image">
							<img src="<?= base_url('assets/uploads/') . $this->session->userdata('foto') ?>" alt="<?= $this->session->userdata('nama') ?>" title="<?= $this->session->userdata('nama') ?>" />
						</div>
						<div class="profile-data">
							<div class="profile-data-name"><?= $this->session->userdata('nama') ?></div>
							<div class="profile-data-title"><?php if ($this->session->userdata('level') == '1') echo 'Admin';
															else echo 'Pegawai' ?></div>
						</div>
						<div class="profile-controls">
							<a href="<?php echo base_url('profile') ?>" class="profile-control-left"><span class="fa fa-info"></span></a>
							<a href="pages-messages.html" class="profile-control-right"><span class="fa fa-envelope"></span></a>
						</div>
					</div>
				</li>
				<?php if ($this->session->userdata('level') == '1'): ?>
					<li class="xn-title">Navigation</li>
					<li <?php if ($this->uri->segment(1) == "overview") {
							echo 'class="active"';
						} ?>>
						<a href="<?= base_url('overview'); ?>"><span class="fa fa-dashboard"></span> <span class="xn-text">Dashboards</span></a>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											if ($url_aktif == "pegawai" || $url_aktif == "kandang" || $url_aktif == "ayam" || $url_aktif == "supplier" || $url_aktif == "pakan" || $url_aktif == "doc" || $url_aktif == "user" || $url_aktif == "vitamin" || $url_aktif == "harga_telur") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Data Master</span></a>
						<ul>
							<li <?php if ($this->uri->segment(1) == "pegawai") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pegawai/'); ?>"><span class="fa fa-group"></span> Pegawai</a></li>
							<li <?php if ($this->uri->segment(1) == "user") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('user/'); ?>"><span class="fa fa-user"></span> User</a></li>
							<li <?php if ($this->uri->segment(1) == "kandang") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('kandang/'); ?>"><span class="fa fa-home"></span> Kandang</a></li>
							<li <?php if ($this->uri->segment(1) == "ayam") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam/'); ?>"><span class="fa fa-twitter"></span> Ayam</a></li>
							<li <?php if ($this->uri->segment(1) == "supplier") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('supplier/'); ?>"><span class="fa fa-users"></span> Supplier</a></li>
							<li <?php if ($this->uri->segment(1) == "pakan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan/'); ?>"><span class="fa fa-bitbucket"></span> Pakan</a></li>
							<li <?php if ($this->uri->segment(1) == "stok_telur") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('stok_telur/'); ?>"><span class="fa fa-bitbucket"></span> Stok Telur (Gudang)</a></li>
                            <li <?php if ($this->uri->segment(1) == "harga_telur") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('harga_telur/'); ?>"><span class="fa fa-money"></span> Harga Telur</a></li>
						</ul>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											$url_aktif2 = $this->uri->segment(2);
											if ($url_aktif == "telur" && $url_aktif2 !== "laporan" || $url_aktif == "pakan_harian" && $url_aktif2 !== "laporan" || $url_aktif == "pakan_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "vitamin_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "vitamin_pakai" && $url_aktif2 !== "laporan" || $url_aktif == "ayam_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "ayam_mati" && $url_aktif2 !== "laporan" || $url_aktif == "penjualan_grosir" || $url_aktif == "penjualan_eceran" || $url_aktif == "pengeluaran" || $url_aktif == "gaji" || $url_aktif == "kasbon") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Transaksi</span></a>
						<ul>

                            <li <?php if ($this->uri->segment(1) == "penjualan_grosir") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_grosir/'); ?>"><span class="fa fa-shopping-cart"></span> Penjualan Grosir</a></li>
                            <li <?php if ($this->uri->segment(1) == "penjualan_eceran") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_eceran/'); ?>"><span class="fa fa-shopping-basket"></span> Penjualan Eceran</a></li>
                            <li <?php if ($this->uri->segment(1) == "pengeluaran") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pengeluaran/'); ?>"><span class="fa fa-credit-card"></span> Pengeluaran</a></li>
                            <li <?php if ($this->uri->segment(1) == "gaji") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('gaji/'); ?>"><span class="fa fa-money"></span> Penggajian Karyawan</a></li>
                            <li <?php if ($this->uri->segment(1) == "kasbon") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('kasbon/'); ?>"><span class="fa"></span> Data Kasbon</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "vitamin_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('vitamin_masuk/'); ?>"><span class="fa fa-bitbucket"></span> Vitamin Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "vitamin_pakai" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('vitamin_pakai/'); ?>"><span class="fa fa-bitbucket"></span> Pemakaian Vitamin</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_masuk/'); ?>"><span class="fa fa-bitbucket"></span> Pakan Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_harian" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_harian/'); ?>"><span class="fa fa-bitbucket"></span> Beri Pakan</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "telur" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('telur/'); ?>"><span class="fa fa-bitbucket"></span>Produksi Harian</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_masuk/'); ?>"><span class="fa fa-twitter"></span> Ayam Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_mati" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_mati/'); ?>"><span class="fa fa-twitter"></span> Data Ayam Mati</a></li>

						</ul>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											$url_aktif2 = $this->uri->segment(2);
											if ($url_aktif == "ayam_mati" && $url_aktif2 == "laporan" || $url_aktif == "ayam_masuk" && $url_aktif2 == "laporan" || $url_aktif == "pakan_masuk" && $url_aktif2 == "laporan" || $url_aktif == "pakan_harian" && $url_aktif2 == "laporan" || $url_aktif == "telur" && $url_aktif2 == "laporan" || $url_aktif == "gaji" && $url_aktif2 == "laporan" || $url_aktif == "penjualan_grosir" && $url_aktif2 == "laporan" || $url_aktif == "penjualan_eceran" && $url_aktif2 == "laporan") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Laporan</span></a>
						<ul>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_mati" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_mati/laporan'); ?>"><span class="fa fa-bitbucket"></span> Ayam Mati</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_masuk" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_masuk/laporan'); ?>"><span class="fa fa-bitbucket"></span> Ayam Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_masuk" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_masuk/laporan'); ?>"><span class="fa fa-bitbucket"></span> Pakan Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_harian" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_harian/laporan'); ?>"><span class="fa fa-bitbucket"></span> Beri Pakan</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "telur" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('telur/laporan'); ?>"><span class="fa fa-bitbucket"></span> Produksi Harian</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "penjualan_grosir" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_grosir/laporan'); ?>"><span class="fa fa-file-text"></span> Penjualan Grosir</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "penjualan_eceran" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_eceran/laporan'); ?>"><span class="fa fa-file-text"></span> Penjualan Eceran</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "gaji" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('gaji/laporan'); ?>"><span class="fa fa-file-text"></span>Penggajian Karyawan   </a></li>
							<li <?php if ($this->uri->segment(1) == "laporan_pl") { echo 'class="active"'; } ?>>
								<a href="<?= base_url('laporan_pl'); ?>">
									<span class="fa fa-bar-chart"></span>
									<strong>Laba-Rugi (P&L)</strong>
								</a>
							</li>
						</ul>
					</li>
				<?php endif; ?>
				<?php if ($this->session->userdata('level') == '2'): ?>
					<li class="xn-title">Navigation</li>
					<li <?php if ($this->uri->segment(1) == "overview") {
							echo 'class="active"';
						} ?>>
						<a href="<?= base_url('overview'); ?>"><span class="fa fa-dashboard"></span> <span class="xn-text">Dashboards</span></a>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											if ($url_aktif == "pegawai" || $url_aktif == "kandang" || $url_aktif == "ayam" || $url_aktif == "supplier" || $url_aktif == "pakan" || $url_aktif == "doc" || $url_aktif == "user" || $url_aktif == "vitamin" || $url_aktif == "harga_telur") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Data Master</span></a>
						<ul>
							<li <?php if ($this->uri->segment(1) == "kandang") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('kandang/'); ?>"><span class="fa fa-home"></span> Data Kandang</a></li>
							<li <?php if ($this->uri->segment(1) == "ayam") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam/'); ?>"><span class="fa fa-twitter"></span> Data Ayam</a></li>
							<li <?php if ($this->uri->segment(1) == "supplier") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('supplier/'); ?>"><span class="fa fa-users"></span> Data Supplier</a></li>
							<li <?php if ($this->uri->segment(1) == "pakan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan/'); ?>"><span class="fa fa-bitbucket"></span> Data Pakan</a></li>
							<li <?php if ($this->uri->segment(1) == "vitamin") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('vitamin/'); ?>"><span class="fa fa-bitbucket"></span> Data Vitamin</a></li>
							<li <?php if ($this->uri->segment(1) == "doc") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('doc/'); ?>"><span class="fa fa-twitter"></span> Data DOC</a></li>
                            <li <?php if ($this->uri->segment(1) == "stok_telur") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('stok_telur/'); ?>"><span class="fa fa-bitbucket"></span> Stok Telur (Gudang)</a></li>
                            <li <?php if ($this->uri->segment(1) == "harga_telur") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('harga_telur/'); ?>"><span class="fa fa-money"></span> Harga Telur</a></li>
						</ul>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											$url_aktif2 = $this->uri->segment(2);
											if ($url_aktif == "telur" && $url_aktif2 !== "laporan" || $url_aktif == "pakan_harian" && $url_aktif2 !== "laporan" || $url_aktif == "pakan_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "vitamin_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "vitamin_pakai" && $url_aktif2 !== "laporan" || $url_aktif == "ayam_masuk" && $url_aktif2 !== "laporan" || $url_aktif == "ayam_mati" && $url_aktif2 !== "laporan" || $url_aktif == "penjualan_grosir" || $url_aktif == "penjualan_eceran" || $url_aktif == "pengeluaran") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Transaksi</span></a>
						<ul>

                            <li <?php if ($this->uri->segment(1) == "penjualan_grosir") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_grosir/'); ?>"><span class="fa fa-shopping-cart"></span> Penjualan Grosir</a></li>
                            <li <?php if ($this->uri->segment(1) == "penjualan_eceran") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_eceran/'); ?>"><span class="fa fa-shopping-basket"></span> Penjualan Eceran</a></li>
                            <li <?php if ($this->uri->segment(1) == "pengeluaran") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pengeluaran/'); ?>"><span class="fa fa-credit-card"></span> Pengeluaran</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "vitamin_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('vitamin_masuk/'); ?>"><span class="fa fa-bitbucket"></span> Vitamin Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "vitamin_pakai" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('vitamin_pakai/'); ?>"><span class="fa fa-bitbucket"></span> Pemakaian Vitamin</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_masuk/'); ?>"><span class="fa fa-bitbucket"></span> Pakan Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_harian" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_harian/'); ?>"><span class="fa fa-bitbucket"></span> Beri Pakan</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "telur" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('telur/'); ?>"><span class="fa fa-circle"></span><span class="xn-text"> Produksi Harian</span></a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_masuk" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_masuk/'); ?>"><span class="fa fa-twitter"></span> Ayam Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_mati" && $url_aktif2 !== "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_mati/'); ?>"><span class="fa fa-twitter"></span> Data Ayam Mati</a></li>

						</ul>
					</li>
					<li class="xn-openable <?php $url_aktif = $this->uri->segment(1);
											$url_aktif2 = $this->uri->segment(2);
											if ($url_aktif == "ayam_mati" && $url_aktif2 == "laporan" || $url_aktif == "ayam_masuk" && $url_aktif2 == "laporan" || $url_aktif == "pakan_masuk" && $url_aktif2 == "laporan" || $url_aktif == "pakan_harian" && $url_aktif2 == "laporan" || $url_aktif == "telur" && $url_aktif2 == "laporan" || $url_aktif == "penjualan_grosir" && $url_aktif2 == "laporan" || $url_aktif == "penjualan_eceran" && $url_aktif2 == "laporan") {
												echo 'active';
											} else {
												echo '';
											} ?>">
						<a href="javascript:void(0)"><span class="fa fa-archive"></span> <span class="xn-text">Laporan</span></a>
						<ul>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_mati" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_mati/laporan'); ?>"><span class="fa fa-bitbucket"></span> Ayam Mati</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "ayam_masuk" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('ayam_masuk/laporan'); ?>"><span class="fa fa-bitbucket"></span> Ayam Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_masuk" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_masuk/laporan'); ?>"><span class="fa fa-bitbucket"></span> Pakan Masuk</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "pakan_harian" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('pakan_harian/laporan'); ?>"><span class="fa fa-bitbucket"></span> Beri Pakan</a></li>
							<li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "telur" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('telur/laporan'); ?>"><span class="fa fa-bitbucket"></span> Produksi Harian</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "penjualan_grosir" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_grosir/laporan'); ?>"><span class="fa fa-file-text"></span> Penjualan Grosir</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "penjualan_eceran" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('penjualan_eceran/laporan'); ?>"><span class="fa fa-file-text"></span> Penjualan Eceran</a></li>
                            <li <?php $url_aktif = $this->uri->segment(1);
								$url_aktif2 = $this->uri->segment(2);
								if ($url_aktif == "gaji" && $url_aktif2 == "laporan") {
									echo 'class="active"';
								} ?>><a href="<?= base_url('gaji/laporan'); ?>"><span class="fa fa-file-text"></span> Laporan Gaji</a></li>
							<li <?php if ($this->uri->segment(1) == "laporan_pl") { echo 'class="active"'; } ?>>
								<a href="<?= base_url('laporan_pl'); ?>">
									<span class="fa fa-bar-chart"></span>
									<strong>Laba-Rugi (P&L)</strong>
								</a>
							</li>
						</ul>
					</li>
				<?php endif; ?>

			</ul>
			<!-- END X-NAVIGATION -->
		</div>
		<!-- END PAGE SIDEBAR -->

		<!-- PAGE CONTENT -->
		<div class="page-content">

			<!-- START X-NAVIGATION VERTICAL -->
			<ul class="x-navigation x-navigation-horizontal x-navigation-panel">
				<!-- TOGGLE NAVIGATION -->
				<li class="xn-icon-button">
					<a href="#" class="x-navigation-minimize"><span class="fa fa-dedent"></span></a>
				</li>
				<!-- END TOGGLE NAVIGATION -->
				<!-- POWER OFF -->
				<li class="xn-icon-button pull-right last">
					<a href="#"><span class="fa fa-power-off"></span></a>
					<ul class="xn-drop-left animated zoomIn">
						<li><a href="#" class="mb-control" data-box="#mb-signout"><span class="fa fa-sign-out"></span> Sign Out</a></li>
					</ul>
				</li>
				<!-- END POWER OFF -->
				<!-- MESSAGES -->
				<!-- <li class="xn-icon-button pull-right">
                        <a href="#"><span class="fa fa-comments"></span></a>
                        <div class="informer informer-danger">4</div>
                        <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                            <div class="panel-heading">
                                <h3 class="panel-title"><span class="fa fa-comments"></span> Messages</h3>                                
                                <div class="pull-right">
                                    <span class="label label-danger">4 new</span>
                                </div>
                            </div>
                            <div class="panel-body list-group list-group-contacts scroll" style="height: 200px;">
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-online"></div>
                                    <img src="<?= base_url('assets/images/users/user2.jpg') ?>" class="pull-left" alt="John Doe"/>
                                    <span class="contacts-title">John Doe</span>
                                    <p>Praesent placerat tellus id augue condimentum</p>
                                </a>
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-away"></div>
                                    <img src="<?= base_url('assets/images/users/user.jpg') ?>" class="pull-left" alt="Dmitry Ivaniuk"/>
                                    <span class="contacts-title">Dmitry Ivaniuk</span>
                                    <p>Donec risus sapien, sagittis et magna quis</p>
                                </a>
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-away"></div>
                                    <img src="<?= base_url('assets/images/users/user3.jpg') ?>" class="pull-left" alt="Nadia Ali"/>
                                    <span class="contacts-title">Nadia Ali</span>
                                    <p>Mauris vel eros ut nunc rhoncus cursus sed</p>
                                </a>
                            </div>     
                            <div class="panel-footer text-center">
                                <a href="pages-messages.html">Show all messages</a>
                            </div>                            
                        </div>                        
                    </li> -->
				<!-- END MESSAGES -->
			</ul>
			<!-- END X-NAVIGATION VERTICAL -->
			<?php $this->load->view("_parts/breadcrumb.php") ?>