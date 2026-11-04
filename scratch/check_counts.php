<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
$tables = ['tbl_penjualan_grosir', 'tbl_penjualan_eceran', 'tbl_pakan_masuk', 'tbl_pakan_harian', 'tbl_telur_harian2', 'tbl_vitamin_masuk', 'tbl_vitamin_pakai', 'tbl_ayam_masuk', 'tbl_ayam_mati', 'tbl_pengeluaran', 'tbl_gaji', 'tbl_kasbon', 'tbl_log_stok_telur', 'tbl_harga_telur', 'tbl_doc'];
foreach ($tables as $t) {
    $res = $conn->query("SELECT COUNT(*) FROM $t");
    $cnt = $res ? $res->fetch_row()[0] : 'ERROR';
    echo "$t: $cnt\n";
}
