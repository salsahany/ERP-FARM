<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
$tables = [
    'tbl_penjualan_grosir' => 'tgl_penjualan',
    'tbl_penjualan_eceran' => 'tgl_penjualan',
    'tbl_pakan_masuk' => 'tgl_masuk',
    'tbl_pakan_harian' => 'tgl_input',
    'tbl_telur_harian2' => 'tgl_input',
    'tbl_ayam_masuk' => 'tgl_masuk',
    'tbl_ayam_mati' => 'tgl_mati',
    'tbl_pengeluaran_operasional' => 'tgl_pengeluaran',
    'tbl_gaji' => 'tanggal_bayar',
    'tbl_kasbon' => 'tanggal_pinjam',
    'tbl_log_stok_telur' => 'tanggal'
];

foreach ($tables as $t => $col) {
    $res = $conn->query("SELECT MAX($col) as max_date, COUNT(*) as cnt FROM $t");
    $r = $res->fetch_assoc();
    echo "$t ($col): Count={$r['cnt']}, MaxDate={$r['max_date']}\n";
}
