<?php $this->load->view('_parts/head-rpt') ?>
<page backtop="10mm" backbottom="10mm" backleft="15mm" backright="15mm">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; }
    h2 { color: #074e7a; margin: 0 0 4px 0; font-size: 16px; }
    h4 { color: #555; margin: 0 0 12px 0; font-size: 12px; font-weight: normal; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
    th, td { padding: 6px 10px; border: 1px solid #ccc; text-align: left; font-size: 11px; }
    th { background: #074e7a; color: white; text-align: center; }
    .amount { text-align: right; font-weight: 600; }
    .section-header td { background: #f0f0f0; font-weight: 700; font-size: 12px; }
    .total-row td { border-top: 2px solid #333; font-weight: 700; font-size: 12px; }
    .text-success { color: #27ae60; }
    .text-danger { color: #c0392b; }
    .badge { padding: 2px 8px; border-radius: 4px; color: white; font-weight: 700; font-size: 12px; }
    .badge-laba { background: #27ae60; }
    .badge-rugi { background: #c0392b; }
</style>

<h2>LAPORAN LABA RUGI (PROFIT & LOSS)</h2>
<h4>Periode: <?= $label_periode ?> &nbsp;|&nbsp; <?= date('d/m/Y', strtotime($tgl_dari)) ?> &mdash; <?= date('d/m/Y', strtotime($tgl_sampai)) ?></h4>

<table>
    <thead>
        <tr>
            <th style="width:65%">Keterangan</th>
            <th style="width:35%">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <!-- PENDAPATAN -->
        <tr class="section-header">
            <td colspan="2" style="background:#d5f5e3; color:#27ae60">▲ PENDAPATAN</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Penjualan Grosir</td>
            <td class="amount text-success"><?= number_format($pl['penjualan_grosir'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Penjualan Eceran</td>
            <td class="amount text-success"><?= number_format($pl['penjualan_eceran'], 0, ',', '.') ?></td>
        </tr>
        <tr style="background:#d5f5e3">
            <td><strong>Total Pendapatan</strong></td>
            <td class="amount text-success"><strong><?= number_format($pl['total_pendapatan'], 0, ',', '.') ?></strong></td>
        </tr>

        <!-- PENGELUARAN -->
        <tr class="section-header">
            <td colspan="2" style="background:#fadbd8; color:#c0392b">▼ PENGELUARAN</td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Biaya Pakan</td>
            <td class="amount text-danger"><?= number_format($pl['biaya_pakan'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Biaya Vitamin/Obat</td>
            <td class="amount text-danger"><?= number_format($pl['biaya_vitamin'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Biaya Pengadaan Ayam</td>
            <td class="amount text-danger"><?= number_format($pl['biaya_ayam'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Biaya Operasional</td>
            <td class="amount text-danger"><?= number_format($pl['biaya_operasional'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;&nbsp;Biaya Gaji Karyawan</td>
            <td class="amount text-danger"><?= number_format($pl['biaya_gaji'], 0, ',', '.') ?></td>
        </tr>
        <tr style="background:#fadbd8">
            <td><strong>Total Pengeluaran</strong></td>
            <td class="amount text-danger"><strong><?= number_format($pl['total_pengeluaran'], 0, ',', '.') ?></strong></td>
        </tr>
    </tbody>
    <tfoot>
        <tr class="total-row" style="background:<?= $pl['status'] === 'LABA' ? '#d5f5e3' : '#fadbd8' ?>">
            <td style="font-size:13px">
                <?= $pl['status'] === 'LABA' ? '✓ LABA BERSIH' : '✗ RUGI BERSIH' ?>
            </td>
            <td class="amount" style="font-size:13px; color:<?= $pl['status'] === 'LABA' ? '#27ae60' : '#c0392b' ?>">
                <?= $pl['status'] === 'RUGI' ? '-' : '' ?><?= number_format(abs($pl['laba_rugi']), 0, ',', '.') ?>
            </td>
        </tr>
        <tr>
            <td style="color:#777">Margin Keuntungan</td>
            <td class="amount" style="color:#777"><?= $pl['margin_persen'] ?>%</td>
        </tr>
    </tfoot>
</table>

<br>
<p style="font-size:10px; color:#999; text-align:right">
    Dicetak pada: <?= date('d/m/Y H:i:s') ?> — Wafiq Farm ERP System
</p>

</page>
