<?php $this->load->view('_parts/header') ?>

<style>
/* ============================================================
   P&L Page — Custom Styles
   ============================================================ */
.pl-card {
    border-radius: 6px;
    padding: 20px 24px;
    margin-bottom: 16px;
    color: white;
    position: relative;
    overflow: hidden;
}
.pl-card .pl-label { font-size: 13px; opacity: .85; margin-bottom: 4px; }
.pl-card .pl-value { font-size: 28px; font-weight: 700; }
.pl-card .pl-icon  { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 50px; opacity: .2; }
.pl-card-pendapatan { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.pl-card-pengeluaran{ background: linear-gradient(135deg, #c0392b, #e74c3c); }
.pl-card-laba       { background: linear-gradient(135deg, #2980b9, #3498db); }
.pl-card-rugi       { background: linear-gradient(135deg, #8e44ad, #9b59b6); }
.pl-card-margin     { background: linear-gradient(135deg, #d35400, #e67e22); }

.section-header {
    border-left: 4px solid #074e7a;
    padding-left: 10px;
    margin: 24px 0 12px;
    font-size: 15px;
    font-weight: 700;
    color: #074e7a;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.pl-table th { background: #f5f7fa; font-size: 12px; text-transform: uppercase; }
.pl-table td.amount { text-align: right; font-weight: 600; }
.pl-table tfoot td { font-weight: 700; font-size: 14px; border-top: 2px solid #ccc; }

.badge-laba { background: #27ae60; color: white; font-size: 13px; padding: 4px 10px; border-radius: 20px; }
.badge-rugi { background: #c0392b; color: white; font-size: 13px; padding: 4px 10px; border-radius: 20px; }
</style>

<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">

            <!-- ============================================================
                 HEADER + FILTER
                 ============================================================ -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="fa fa-bar-chart"></span>
                        Laporan Laba-Rugi (P&amp;L)
                        &nbsp;
                        <?php if ($pl['status'] === 'LABA'): ?>
                            <span class="badge-laba"><span class="fa fa-arrow-up"></span> LABA</span>
                        <?php else: ?>
                            <span class="badge-rugi"><span class="fa fa-arrow-down"></span> RUGI</span>
                        <?php endif; ?>
                    </h3>
                </div>
                <div class="panel-body">

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <!-- Filter Form -->
                    <div class="row">
                        <!-- Filter Bulan/Tahun -->
                        <div class="col-md-6">
                            <form method="GET" action="<?= site_url('laporan_pl') ?>" class="form-inline">
                                <strong>Filter Bulan:</strong>&nbsp;
                                <select name="bulan" class="form-control input-sm">
                                    <?php
                                    $nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                    for ($m = 1; $m <= 12; $m++):
                                    ?>
                                    <option value="<?= $m ?>" <?= $bulan == $m ? 'selected' : '' ?>>
                                        <?= $nama_bulan[$m] ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                                &nbsp;
                                <select name="tahun" class="form-control input-sm">
                                    <?php foreach ($option_tahun as $t): ?>
                                    <option value="<?= $t->tahun ?>" <?= $tahun == $t->tahun ? 'selected' : '' ?>>
                                        <?= $t->tahun ?>
                                    </option>
                                    <?php endforeach; ?>
                                    <!-- Fallback: tahun ini -->
                                    <?php if (empty($option_tahun)): ?>
                                    <option value="<?= date('Y') ?>" selected><?= date('Y') ?></option>
                                    <?php endif; ?>
                                </select>
                                &nbsp;
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <span class="fa fa-search"></span> Tampilkan
                                </button>
                            </form>
                            <div style="margin-top:8px">
                                <button onclick="window.print()" class="btn btn-default btn-sm">
                                    <span class="fa fa-print"></span> Cetak
                                </button>
                                <a href="<?= site_url('laporan_pl/cetak_pdf?tgl_dari='.$tgl_dari.'&tgl_sampai='.$tgl_sampai) ?>" 
                                   class="btn btn-danger btn-sm" target="_blank">
                                    <span class="fa fa-file-pdf-o"></span> Export PDF
                                </a>
                            </div>
                        </div>

                        <!-- Filter Rentang Tanggal Kustom -->
                        <div class="col-md-6">
                            <form method="GET" action="<?= site_url('laporan_pl/custom') ?>" class="form-inline">
                                <strong>Rentang Tanggal:</strong>&nbsp;
                                <input type="date" name="tgl_dari" class="form-control input-sm"
                                       value="<?= $tgl_dari ?>" max="<?= date('Y-m-d') ?>">
                                &nbsp;s/d&nbsp;
                                <input type="date" name="tgl_sampai" class="form-control input-sm"
                                       value="<?= $tgl_sampai ?>" max="<?= date('Y-m-d') ?>">
                                &nbsp;
                                <button type="submit" class="btn btn-info btn-sm">
                                    <span class="fa fa-filter"></span> Filter
                                </button>
                            </form>
                        </div>
                    </div>

                    <hr style="margin: 12px 0">
                    <p class="text-muted" style="font-size:13px">
                        <span class="fa fa-calendar"></span>
                        Periode: <strong><?= $label_periode ?></strong>
                        &nbsp;|&nbsp;
                        <?= date('d/m/Y', strtotime($tgl_dari)) ?> &mdash; <?= date('d/m/Y', strtotime($tgl_sampai)) ?>
                    </p>
                </div>
            </div>

            <!-- ============================================================
                 KPI CARDS
                 ============================================================ -->
            <div class="row">
                <div class="col-md-3">
                    <div class="pl-card pl-card-pendapatan">
                        <div class="pl-label"><span class="fa fa-arrow-up"></span> Total Pendapatan</div>
                        <div class="pl-value">Rp <?= number_format($pl['total_pendapatan'], 0, ',', '.') ?></div>
                        <span class="pl-icon fa fa-money"></span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pl-card pl-card-pengeluaran">
                        <div class="pl-label"><span class="fa fa-arrow-down"></span> Total Pengeluaran</div>
                        <div class="pl-value">Rp <?= number_format($pl['total_pengeluaran'], 0, ',', '.') ?></div>
                        <span class="pl-icon fa fa-credit-card"></span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pl-card <?= $pl['status'] === 'LABA' ? 'pl-card-laba' : 'pl-card-rugi' ?>">
                        <div class="pl-label">
                            <span class="fa fa-<?= $pl['status'] === 'LABA' ? 'thumbs-up' : 'thumbs-down' ?>"></span>
                            <?= $pl['status'] ?>
                        </div>
                        <div class="pl-value">Rp <?= number_format(abs($pl['laba_rugi']), 0, ',', '.') ?></div>
                        <span class="pl-icon fa fa-line-chart"></span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pl-card pl-card-margin">
                        <div class="pl-label"><span class="fa fa-percent"></span> Margin Keuntungan</div>
                        <div class="pl-value"><?= $pl['margin_persen'] ?>%</div>
                        <span class="pl-icon fa fa-pie-chart"></span>
                    </div>
                </div>
            </div>

            <!-- ============================================================
                 DETAIL TABLE
                 ============================================================ -->
            <div class="row">
                <!-- Tabel P&L -->
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="fa fa-table"></span> Rincian P&amp;L</h3>
                        </div>
                        <div class="panel-body" style="padding: 0">
                            <table class="table pl-table" style="margin-bottom:0">
                                <thead>
                                    <tr>
                                        <th style="width:60%">Keterangan</th>
                                        <th class="text-right">Jumlah (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- PENDAPATAN -->
                                    <tr>
                                        <td colspan="2" style="background:#eafaf1; padding: 6px 12px">
                                            <strong style="color:#27ae60">▲ PENDAPATAN</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-shopping-cart text-success"></span> &nbsp;Penjualan Grosir</td>
                                        <td class="amount text-success"><?= number_format($pl['penjualan_grosir'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-shopping-basket text-success"></span> &nbsp;Penjualan Eceran</td>
                                        <td class="amount text-success"><?= number_format($pl['penjualan_eceran'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr style="background:#eafaf1; font-weight:700">
                                        <td>Total Pendapatan</td>
                                        <td class="amount text-success"><?= number_format($pl['total_pendapatan'], 0, ',', '.') ?></td>
                                    </tr>

                                    <!-- PENGELUARAN -->
                                    <tr>
                                        <td colspan="2" style="background:#fdedec; padding: 6px 12px">
                                            <strong style="color:#c0392b">▼ PENGELUARAN</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-bitbucket text-danger"></span> &nbsp;Biaya Pakan</td>
                                        <td class="amount text-danger"><?= number_format($pl['biaya_pakan'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-medkit text-danger"></span> &nbsp;Biaya Vitamin/Obat</td>
                                        <td class="amount text-danger"><?= number_format($pl['biaya_vitamin'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-twitter text-danger"></span> &nbsp;Biaya Pengadaan Ayam</td>
                                        <td class="amount text-danger"><?= number_format($pl['biaya_ayam'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-bolt text-danger"></span> &nbsp;Biaya Operasional</td>
                                        <td class="amount text-danger"><?= number_format($pl['biaya_operasional'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="fa fa-money text-danger"></span> &nbsp;Biaya Gaji Karyawan</td>
                                        <td class="amount text-danger"><?= number_format($pl['biaya_gaji'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr style="background:#fdedec; font-weight:700">
                                        <td>Total Pengeluaran</td>
                                        <td class="amount text-danger"><?= number_format($pl['total_pengeluaran'], 0, ',', '.') ?></td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background: <?= $pl['status'] === 'LABA' ? '#eafaf1' : '#fdedec' ?>">
                                        <td style="font-size:15px">
                                            <?= $pl['status'] === 'LABA' ? '✅ LABA BERSIH' : '❌ RUGI BERSIH' ?>
                                        </td>
                                        <td class="amount" style="font-size:16px; color:<?= $pl['status'] === 'LABA' ? '#27ae60' : '#c0392b' ?>">
                                            <?= $pl['status'] === 'RUGI' ? '-' : '' ?><?= number_format(abs($pl['laba_rugi']), 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#777">Margin Keuntungan</td>
                                        <td class="amount" style="color:#777"><?= $pl['margin_persen'] ?>%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pie Chart Komposisi SEMUA Pengeluaran -->
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="fa fa-pie-chart"></span> Komposisi Seluruh Pengeluaran</h3>
                        </div>
                        <div class="panel-body">
                            <canvas id="chartOpex" height="250"></canvas>
                            <?php if ($pl['total_pengeluaran'] <= 0): ?>
                                <p class="text-center text-muted" style="margin-top:20px">Tidak ada data pengeluaran pada periode ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Gauge P&L -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="fa fa-tachometer"></span> Ringkasan Periode</h3>
                        </div>
                        <div class="panel-body" style="text-align:center">
                            <table style="width:100%; border-collapse:collapse">
                                <tr>
                                    <td style="width:50%; padding:10px; border-right:1px solid #eee">
                                        <div style="font-size:12px; color:#999; text-transform:uppercase">Pendapatan</div>
                                        <div style="font-size:18px; font-weight:700; color:#27ae60">
                                            Rp <?= number_format($pl['total_pendapatan'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                    <td style="width:50%; padding:10px">
                                        <div style="font-size:12px; color:#999; text-transform:uppercase">Pengeluaran</div>
                                        <div style="font-size:18px; font-weight:700; color:#c0392b">
                                            Rp <?= number_format($pl['total_pengeluaran'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding:16px; border-top:1px solid #eee; text-align:center">
                                        <div style="font-size:12px; color:#999; text-transform:uppercase">
                                            <?= $pl['status'] ?> Bersih
                                        </div>
                                        <div style="font-size:26px; font-weight:700; color:<?= $pl['status'] === 'LABA' ? '#27ae60' : '#c0392b' ?>">
                                            <?= $pl['status'] === 'RUGI' ? '-' : '' ?>Rp <?= number_format(abs($pl['laba_rugi']), 0, ',', '.') ?>
                                        </div>
                                        <div style="font-size:13px; color:#777; margin-top:4px">
                                            Margin: <?= $pl['margin_persen'] ?>%
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================
                 TREND CHART BULANAN
                 ============================================================ -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="fa fa-line-chart"></span> Tren P&amp;L Bulanan —
                        <span id="labelTahunTrend"><?= $tahun ?></span>
                        &nbsp;
                        <div class="pull-right">
                            <select id="selectTahunTrend" class="form-control input-sm" style="display:inline-block; width:auto">
                                <?php foreach ($option_tahun as $t): ?>
                                <option value="<?= $t->tahun ?>" <?= $tahun == $t->tahun ? 'selected' : '' ?>>
                                    <?= $t->tahun ?>
                                </option>
                                <?php endforeach; ?>
                                <?php if (empty($option_tahun)): ?>
                                <option value="<?= date('Y') ?>" selected><?= date('Y') ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </h3>
                </div>
                <div class="panel-body">
                    <canvas id="chartTrendPL" height="100"></canvas>
                </div>
            </div>

            <!-- ============================================================
                 DETAIL TRANSAKSI PENJUALAN GROSIR
                 ============================================================ -->
            <?php if (!empty($detail_grosir)): ?>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="fa fa-list-alt"></span> Rincian Transaksi Penjualan Grosir
                        <span class="badge" style="background:#27ae60"><?= count($detail_grosir) ?> transaksi</span>
                    </h3>
                </div>
                <div class="panel-body" style="padding:0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" style="margin-bottom:0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Pembeli</th>
                                    <th>Jenis Telur</th>
                                    <th class="text-right">Jumlah (Butir)</th>
                                    <th class="text-right">Harga/Butir</th>
                                    <th class="text-right">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach ($detail_grosir as $dg): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($dg->tgl_penjualan)) ?></td>
                                    <td><?= htmlspecialchars($dg->nama_pembeli) ?></td>
                                    <td><span class="label label-info"><?= $dg->jenis_telur ?></span></td>
                                    <td class="text-right"><?= number_format($dg->jumlah_butir, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($dg->harga_per_butir, 0, ',', '.') ?></td>
                                    <td class="text-right" style="font-weight:600; color:#27ae60"><?= number_format($dg->total_harga, 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr style="background:#eafaf1; font-weight:700">
                                    <td colspan="6">TOTAL PENJUALAN GROSIR</td>
                                    <td class="text-right" style="color:#27ae60; font-size:14px">Rp <?= number_format($pl['penjualan_grosir'], 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php $this->load->view('_parts/javascript') ?>

<!-- Chart.js (CDN — tidak perlu install) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// ============================================================
// Komposisi SELURUH Pengeluaran — Doughnut Chart
// Menampilkan Pakan, Vitamin, Ayam, Operasional, dan Gaji
// ============================================================
<?php
// Bangun data doughnut dari SEMUA komponen pengeluaran
$full_opex_labels = [];
$full_opex_values = [];
$full_opex_colors = ['#e74c3c','#3498db','#f39c12','#9b59b6','#1abc9c'];

$komponen = [
    ['label' => 'Pakan',        'value' => $pl['biaya_pakan']],
    ['label' => 'Vitamin/Obat',  'value' => $pl['biaya_vitamin']],
    ['label' => 'Pengadaan Ayam','value' => $pl['biaya_ayam']],
    ['label' => 'Operasional',   'value' => $pl['biaya_operasional']],
    ['label' => 'Gaji',          'value' => $pl['biaya_gaji']],
];
foreach ($komponen as $k) {
    if ($k['value'] > 0) {
        $full_opex_labels[] = $k['label'];
        $full_opex_values[] = $k['value'];
    }
}
?>
var opexLabels = <?= json_encode($full_opex_labels) ?>;
var opexValues = <?= json_encode($full_opex_values) ?>;
var opexColors = <?= json_encode(array_slice($full_opex_colors, 0, count($full_opex_labels))) ?>;

if (opexValues.length > 0) {
    new Chart(document.getElementById('chartOpex'), {
        type: 'doughnut',
        data: {
            labels: opexLabels,
            datasets: [{
                data: opexValues,
                backgroundColor: opexColors,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            var total = ctx.dataset.data.reduce(function(a,b){ return a+b; }, 0);
                            var persen = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                            return ' ' + ctx.label + ': Rp ' + ctx.parsed.toLocaleString('id-ID') + ' (' + persen + '%)';
                        }
                    }
                }
            }
        }
    });
}

// ============================================================
// Tren P&L — Bar + Line Chart
// ============================================================
var trendCtx = document.getElementById('chartTrendPL').getContext('2d');

<?php
$trend_labels      = [];
$trend_pendapatan  = [];
$trend_pengeluaran = [];
$trend_laba        = [];
$nama_bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$map = [];
foreach ($trend as $row) { $map[(int)$row->bulan] = $row; }
for ($m = 1; $m <= 12; $m++) {
    $trend_labels[]      = $nama_bln[$m];
    $trend_pendapatan[]  = isset($map[$m]) ? (float)$map[$m]->pendapatan  : 0;
    $trend_pengeluaran[] = isset($map[$m]) ? (float)$map[$m]->pengeluaran : 0;
    $trend_laba[]        = isset($map[$m]) ? (float)$map[$m]->laba_rugi   : 0;
}
?>

var trendChart = new Chart(trendCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($trend_labels) ?>,
        datasets: [
            {
                label: 'Pendapatan',
                data: <?= json_encode($trend_pendapatan) ?>,
                backgroundColor: 'rgba(39,174,96,0.7)',
                borderColor: '#27ae60',
                borderWidth: 1
            },
            {
                label: 'Pengeluaran',
                data: <?= json_encode($trend_pengeluaran) ?>,
                backgroundColor: 'rgba(192,57,43,0.7)',
                borderColor: '#c0392b',
                borderWidth: 1
            },
            {
                label: 'Laba/Rugi',
                data: <?= json_encode($trend_laba) ?>,
                type: 'line',
                borderColor: '#3498db',
                backgroundColor: 'rgba(52,152,219,0.1)',
                borderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.3,
                yAxisID: 'y'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index' },
        plugins: {
            legend: { position: 'top' },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        var val = ctx.parsed.y;
                        var prefix = val < 0 ? '-Rp ' : 'Rp ';
                        return ctx.dataset.label + ': ' + prefix + Math.abs(val).toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(v) {
                        if (Math.abs(v) >= 1000000) return (v/1000000).toFixed(1) + 'jt';
                        if (Math.abs(v) >= 1000) return (v/1000).toFixed(0) + 'rb';
                        return v;
                    }
                }
            }
        }
    }
});

// Update tren saat tahun berubah
document.getElementById('selectTahunTrend').addEventListener('change', function() {
    var tahun = this.value;
    document.getElementById('labelTahunTrend').textContent = tahun;

    fetch('<?= site_url('laporan_pl/get_trend_ajax') ?>?tahun=' + tahun)
        .then(function(r){ return r.json(); })
        .then(function(d) {
            trendChart.data.datasets[0].data = d.pendapatan;
            trendChart.data.datasets[1].data = d.pengeluaran;
            trendChart.data.datasets[2].data = d.laba_rugi;
            trendChart.update();
        });
});
</script>

<?php $this->load->view('_parts/footer') ?>
