<script type="text/javascript" src="<?php echo base_url('js/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/tableExport.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/jquery.base64.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/html2canvas.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/jspdf/libs/sprintf.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/jspdf/jspdf.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/tableexport/jspdf/libs/base64.js') ?>"></script>

<!-- TEMPLATE FILTER LAPORAN PRODUKSI HARIAN UNTUK SEMUA MENU BERTANGGAL -->
<style>
	.dt-laporan-filter-panel {
		background: #ffffff;
		border: 1px solid #e5e5e5;
		border-radius: 4px;
		margin-bottom: 20px;
		box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
	}

	.dt-laporan-filter-panel .panel-heading {
		background: #f8fafc;
		border-bottom: 1px solid #e5e5e5;
		padding: 10px 15px;
	}

	.dt-laporan-filter-panel .panel-title {
		font-size: 14px;
		font-weight: 600;
		color: #33414e;
		margin: 0;
	}

	.dt-laporan-filter-panel .panel-body {
		padding: 15px 20px;
	}

	.dt-laporan-filter-panel .control-label {
		font-weight: 600;
		color: #33414e;
		padding-top: 7px;
	}

	.dt-laporan-filter-panel .form-group {
		margin-bottom: 15px;
	}
</style>

<script type="text/javascript">
	(function($) {
		if (!$) return;

		// Helper: Parse date from text in table cell to YYYY-MM-DD
		function parseCellDate(text) {
			if (!text) return null;
			text = text.replace(/<[^>]*>/g, '').trim();
			if (!text) return null;

			// 1. YYYY-MM-DD
			var m1 = text.match(/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})/);
			if (m1) {
				var y = m1[1];
				var m = ('0' + m1[2]).slice(-2);
				var d = ('0' + m1[3]).slice(-2);
				return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
			}

			// 2. DD-MM-YYYY
			var m2 = text.match(/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})/);
			if (m2) {
				var d = ('0' + m2[1]).slice(-2);
				var m = ('0' + m2[2]).slice(-2);
				var y = m2[3];
				return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
			}

			// 3. DD Mon YYYY (e.g. 15 Oct 2026, 01 Januari 2026)
			var m3 = text.match(/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})/);
			if (m3) {
				var d = ('0' + m3[1]).slice(-2);
				var monStr = m3[2].toLowerCase().substr(0, 3);
				var monthMap = {
					'jan': '01', 'feb': '02', 'mar': '03', 'apr': '04',
					'mei': '05', 'may': '05', 'jun': '06', 'jul': '07',
					'agu': '08', 'aug': '08', 'sep': '09', 'okt': '10',
					'oct': '10', 'nov': '11', 'des': '12', 'dec': '12'
				};
				var m = monthMap[monStr] || '01';
				var y = m3[3];
				return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
			}

			return null;
		}

		// Helper: Identify date column in table header
		function findDateColumnIndex($table) {
			var dateIdx = -1;
			var $headers = $table.find('thead tr:first th');

			$headers.each(function(idx) {
				var text = $(this).text().trim().toLowerCase();
				if (text === 'tanggal' || text === 'tgl' ||
					text.indexOf('tanggal masuk') !== -1 || text.indexOf('tgl masuk') !== -1 ||
					text.indexOf('tanggal input') !== -1 || text.indexOf('tgl input') !== -1 ||
					text.indexOf('tanggal penjualan') !== -1 || text.indexOf('tgl penjualan') !== -1 ||
					text.indexOf('tanggal bayar') !== -1 || text.indexOf('tgl bayar') !== -1 ||
					text.indexOf('tanggal pinjam') !== -1 || text.indexOf('tgl pinjam') !== -1 ||
					text.indexOf('tanggal mati') !== -1 || text.indexOf('tgl mati') !== -1 ||
					text.indexOf('tanggal berlaku') !== -1 || text.indexOf('tgl berlaku') !== -1) {
					dateIdx = idx;
					return false;
				}
			});

			if (dateIdx === -1) {
				$headers.each(function(idx) {
					var text = $(this).text().trim().toLowerCase();
					if (text.indexOf('tanggal') !== -1 || text.indexOf('tgl') !== -1) {
						dateIdx = idx;
						return false;
					}
				});
			}

			if (dateIdx === -1) {
				$headers.each(function(idx) {
					var text = $(this).text().trim().toLowerCase();
					if (text.indexOf('update') !== -1) {
						dateIdx = idx;
						return false;
					}
				});
			}

			return dateIdx;
		}

		// Helper: Collect unique years from table rows
		function getYearsFromTable($table, dateColIdx) {
			var years = {};
			var curY = (new Date()).getFullYear().toString();
			years[curY] = true;

			$table.find('tbody tr').each(function() {
				var $td = $(this).find('td').eq(dateColIdx);
				if ($td.length) {
					var p = parseCellDate($td.text());
					if (p && p.year) {
						years[p.year] = true;
					}
				}
			});

			return Object.keys(years).sort().reverse();
		}

		// ============================================================
		// Register DataTables Global Search Extension ONCE
		// IMPORTANT: Only filter when user explicitly activated filter
		// via the "Tampilkan" button. Use a global flag, not per-table
		// data, to avoid interference from DataTable re-initialization.
		// ============================================================
		if ($.fn.dataTable && $.fn.dataTable.ext && !$.fn.dataTable.ext.search.__universalDateFilter) {
			$.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
				// Use a global registry keyed by table ID to store filter state
				// This survives DataTable re-initialization (reinit.js)
				var tableId = settings.nTable.id || '';
				var registry = window.__dtUniversalFilters;
				if (!registry) return true;

				var filter = null;
				if (tableId && registry[tableId]) {
					filter = registry[tableId];
				} else {
					// Fallback: check jQuery data on the table element
					var $table = $(settings.nTable);
					filter = $table.data('universalDateFilter');
				}

				// Skip if no filter, inactive, or no mode selected
				if (!filter || !filter.active || !filter.mode) return true;
				// Skip server-side tables
				if (settings.oFeatures && settings.oFeatures.bServerSide) return true;

				var colIdx = filter.colIdx;
				if (colIdx === undefined || colIdx === null || colIdx < 0) return true;

				var raw = data[colIdx] || '';
				var parsed = parseCellDate(raw);
				if (!parsed) return false;

				var mode = filter.mode;

				// If required filter values are missing, show all rows
				if (mode === '1' && !filter.tanggal) return true;
				if (mode === '2' && !(filter.bulan || filter.tahun)) return true;
				if (mode === '3' && !filter.tahun) return true;
				if (mode === '4' && !(filter.tglAwal || filter.tglAkhir)) return true;

				if (mode === '1') {
					return parsed.full === filter.tanggal;
				} else if (mode === '2') {
					if (filter.bulan && filter.tahun) {
						return parsed.month === filter.bulan && parsed.year === filter.tahun;
					} else if (filter.bulan) {
						return parsed.month === filter.bulan;
					} else if (filter.tahun) {
						return parsed.year === filter.tahun;
					}
					return true;
				} else if (mode === '3') {
					return filter.tahun ? (parsed.year === filter.tahun) : true;
				} else if (mode === '4') {
					if (filter.tglAwal && filter.tglAkhir) {
						return parsed.full >= filter.tglAwal && parsed.full <= filter.tglAkhir;
					} else if (filter.tglAwal) {
						return parsed.full >= filter.tglAwal;
					} else if (filter.tglAkhir) {
						return parsed.full <= filter.tglAkhir;
					}
					return true;
				}
				return true;
			});
			$.fn.dataTable.ext.search.__universalDateFilter = true;
		}

		// Initialize global filter registry
		if (!window.__dtUniversalFilters) {
			window.__dtUniversalFilters = {};
		}

		// Helper: Store filter in both jQuery data and global registry
		function storeFilter($table, filterData) {
			$table.data('universalDateFilter', filterData);
			// Also store in global registry keyed by table element id
			var tableId = $table.attr('id');
			if (!tableId) {
				// Generate a stable id if table doesn't have one
				tableId = 'dt_filter_' + Math.random().toString(36).substr(2, 9);
				$table.attr('id', tableId);
			}
			window.__dtUniversalFilters[tableId] = filterData;
		}

		// Attach filter bar with Laporan Produksi Harian template
		function setupUniversalDateFilters() {
			// If the page is already an existing report page with its own form filter, skip
			if ($('form select#filter').length > 0 || $('form select[name="filter"]').length > 0) {
				return;
			}

			$('.datatable').each(function() {
				var $table = $(this);
				if ($table.data('hasDateFilterBox')) return;

				var colIdx = findDateColumnIndex($table);
				if (colIdx === -1) return;

				$table.data('hasDateFilterBox', true);

				var years = getYearsFromTable($table, colIdx);
				var yearOptions = '<option value="">Pilih</option>';
				for (var i = 0; i < years.length; i++) {
					yearOptions += '<option value="' + years[i] + '">' + years[i] + '</option>';
				}

				var todayStr = (new Date()).toISOString().split('T')[0];

				var monthNames = {
					'01': 'Januari', '02': 'Februari', '03': 'Maret', '04': 'April',
					'05': 'Mei', '06': 'Juni', '07': 'Juli', '08': 'Agustus',
					'09': 'September', '10': 'Oktober', '11': 'November', '12': 'Desember'
				};

				// Template persis seperti Laporan Produksi Harian
				var filterBoxHtml =
					'<div class="panel panel-default dt-laporan-filter-panel">' +
					'<div class="panel-heading">' +
					'<h3 class="panel-title"><i class="fa fa-filter"></i> Filter Data</h3>' +
					'</div>' +
					'<div class="panel-body">' +
					'<div class="form-horizontal">' +
					'<div class="form-group">' +
					'<div class="row">' +
					'<label class="col-md-2 control-label">Filter Berdasarkan</label>' +
					'<div class="col-md-3">' +
					'<select class="form-control select dt-filter-select">' +
					'<option value="">Pilih</option>' +
					'<option value="1">Per Tanggal</option>' +
					'<option value="2">Per Bulan</option>' +
					'<option value="3">Per Tahun</option>' +
					'<option value="4">Interval</option>' +
					'</select>' +
					'</div>' +
					'</div>' +
					'</div>' +

					'<!-- Form Tanggal -->' +
					'<div class="form-group dt-form-tanggal" style="display:none;">' +
					'<div class="row">' +
					'<label class="col-md-2 control-label">Tanggal</label>' +
					'<div class="col-md-3">' +
					'<div class="input-group">' +
					'<input type="date" class="form-control dt-input-tanggal" value="' + todayStr + '">' +
					'<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>' +
					'</div>' +
					'</div>' +
					'</div>' +
					'</div>' +

					'<!-- Form Bulan -->' +
					'<div class="form-group dt-form-bulan" style="display:none;">' +
					'<div class="row">' +
					'<label class="col-md-2 control-label">Bulan</label>' +
					'<div class="col-md-3">' +
					'<select class="form-control select dt-select-bulan">' +
					'<option value="">Pilih</option>' +
					'<option value="01">Januari</option>' +
					'<option value="02">Februari</option>' +
					'<option value="03">Maret</option>' +
					'<option value="04">April</option>' +
					'<option value="05">Mei</option>' +
					'<option value="06">Juni</option>' +
					'<option value="07">Juli</option>' +
					'<option value="08">Agustus</option>' +
					'<option value="09">September</option>' +
					'<option value="10">Oktober</option>' +
					'<option value="11">November</option>' +
					'<option value="12">Desember</option>' +
					'</select>' +
					'</div>' +
					'</div>' +
					'</div>' +

					'<!-- Form Tahun -->' +
					'<div class="form-group dt-form-tahun" style="display:none;">' +
					'<div class="row">' +
					'<label class="col-md-2 control-label">Tahun</label>' +
					'<div class="col-md-3">' +
					'<select class="form-control select dt-select-tahun">' +
					yearOptions +
					'</select>' +
					'</div>' +
					'</div>' +
					'</div>' +

					'<!-- Form Interval -->' +
					'<div class="form-group dt-form-interval" style="display:none;">' +
					'<div class="row">' +
					'<label class="col-md-2 control-label">Pilih Interval Tanggal</label>' +
					'<div class="col-md-5">' +
					'<div class="input-group">' +
					'<input type="date" class="form-control dt-input-tgl-awal" value="' + todayStr + '">' +
					'<span class="input-group-addon add-on"> - </span>' +
					'<input type="date" class="form-control dt-input-tgl-akhir" value="' + todayStr + '">' +
					'</div>' +
					'</div>' +
					'</div>' +
					'</div>' +

					'<div class="row" style="margin-top:10px;">' +
					'<div class="col-md-offset-2 col-md-10">' +
					'<button type="button" class="btn btn-success dt-btn-tampilkan" style="margin-right:5px;">Tampilkan</button>' +
					'<button type="button" class="btn btn-primary dt-btn-reset">Reset Filter</button>' +
					'<span class="dt-filter-badge label label-info" style="display:none; font-size:12px; margin-left:10px; padding:6px 10px; vertical-align:middle;"></span>' +
					'</div>' +
					'</div>' +

					'</div>' +
					'</div>' +
					'</div>';

				var $filterBox = $(filterBoxHtml);

				// Insert above table wrapper or table
				var $wrapper = $table.closest('.table-responsive');
				if ($wrapper.length) {
					$wrapper.before($filterBox);
				} else {
					$table.before($filterBox);
				}

				var $selectFilter = $filterBox.find('.dt-filter-select');
				var $formTanggal = $filterBox.find('.dt-form-tanggal');
				var $formBulan = $filterBox.find('.dt-form-bulan');
				var $formTahun = $filterBox.find('.dt-form-tahun');
				var $formInterval = $filterBox.find('.dt-form-interval');

				var $inputTanggal = $filterBox.find('.dt-input-tanggal');
				var $selectBulan = $filterBox.find('.dt-select-bulan');
				var $selectTahun = $filterBox.find('.dt-select-tahun');
				var $inputTglAwal = $filterBox.find('.dt-input-tgl-awal');
				var $inputTglAkhir = $filterBox.find('.dt-input-tgl-akhir');

				var $btnTampilkan = $filterBox.find('.dt-btn-tampilkan');
				var $btnReset = $filterBox.find('.dt-btn-reset');
				var $badge = $filterBox.find('.dt-filter-badge');

				// Event: Ganti tipe filter (persis seperti js_laporan.php)
				$selectFilter.on('change', function() {
					var val = $(this).val();
					if (val == '1') {
						$formBulan.hide(); $formTahun.hide(); $formInterval.hide();
						$formTanggal.show();
					} else if (val == '2') {
						$formTanggal.hide(); $formInterval.hide();
						$formBulan.show(); $formTahun.show();
					} else if (val == '3') {
						$formTanggal.hide(); $formBulan.hide(); $formInterval.hide();
						$formTahun.show();
					} else if (val == '4') {
						$formTanggal.hide(); $formBulan.hide(); $formTahun.hide();
						$formInterval.show();
					} else {
						$formTanggal.hide(); $formBulan.hide(); $formTahun.hide(); $formInterval.hide();
					}
				});

				// Event: Klik Tampilkan
				$btnTampilkan.on('click', function() {
					var mode = $selectFilter.val();
					if (!mode) {
						alert('Silakan pilih jenis filter terlebih dahulu.');
						return;
					}

					var tanggal = $inputTanggal.val();
					var bulan = $selectBulan.val();
					var tahun = $selectTahun.val();
					var tglAwal = $inputTglAwal.val();
					var tglAkhir = $inputTglAkhir.val();

					var hasFilter = false;
					if (mode === '1' && tanggal) hasFilter = true;
					if (mode === '2' && (bulan || tahun)) hasFilter = true;
					if (mode === '3' && tahun) hasFilter = true;
					if (mode === '4' && (tglAwal || tglAkhir)) hasFilter = true;

					var filterData = {
						colIdx: colIdx,
						active: hasFilter,
						mode: mode,
						tanggal: tanggal,
						bulan: bulan,
						tahun: tahun,
						tglAwal: tglAwal,
						tglAkhir: tglAkhir
					};

					// Badge display
					var labelText = '';
					if (mode == '1') {
						var parts = (filterData.tanggal || '').split('-');
						labelText = 'Filter: ' + (parts[2]||'') + '-' + (parts[1]||'') + '-' + (parts[0]||'');
					} else if (mode == '2') {
						labelText = 'Filter: ' + (monthNames[filterData.bulan] || '') + ' ' + (filterData.tahun || '');
					} else if (mode == '3') {
						labelText = 'Filter: Tahun ' + (filterData.tahun || '');
					} else if (mode == '4') {
						labelText = 'Filter: ' + (filterData.tglAwal || '') + ' s/d ' + (filterData.tglAkhir || '');
					}

					$badge.text(labelText).show();
					storeFilter($table, filterData);

					// Redraw the DataTable to apply filter
					if ($.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
						$table.DataTable().draw();
					} else if ($table.dataTable) {
						$table.dataTable().fnDraw();
					}
				});

				// Event: Klik Reset Filter
				$btnReset.on('click', function() {
					$selectFilter.val('');
					$formTanggal.hide(); $formBulan.hide(); $formTahun.hide(); $formInterval.hide();
					$selectBulan.val('');
					$selectTahun.val('');
					$badge.hide();

					storeFilter($table, { active: false });

					if ($.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
						$table.DataTable().draw();
					} else if ($table.dataTable) {
						$table.dataTable().fnDraw();
					}
				});
			});
		}

		$(document).ready(function() {
			setupUniversalDateFilters();
			setTimeout(setupUniversalDateFilters, 500);
			setTimeout(setupUniversalDateFilters, 1200);
		});

	})(jQuery);
</script>