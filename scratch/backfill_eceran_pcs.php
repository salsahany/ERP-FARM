<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');

$prices = [];
$res_price = $conn->query("SELECT Jenis_Telur, Harga_Satuan_Butir FROM tbl_harga_telur ORDER BY Tanggal_Berlaku DESC");
while ($row = $res_price->fetch_assoc()) {
    if (!isset($prices[$row['Jenis_Telur']])) {
        $prices[$row['Jenis_Telur']] = (float)$row['Harga_Satuan_Butir'];
    }
}

$harga_te = isset($prices['TE']) ? $prices['TE'] : 2000;
$harga_tr = isset($prices['TR']) ? $prices['TR'] : 1500;
$harga_tm = isset($prices['TM']) ? $prices['TM'] : 1800;
$harga_ks = isset($prices['KS']) ? $prices['KS'] : 1700;

$result = $conn->query("SELECT * FROM tbl_penjualan_eceran WHERE total_pcs = 0");
while ($row = $result->fetch_assoc()) {
    $id = $row['id_eceran'];
    
    $pcs_normal = ($harga_te > 0 && $row['total_rp'] > 0) ? floor($row['total_rp'] / $harga_te) : 0;
    $pcs_retak = ($harga_tr > 0 && $row['total_retak_rp'] > 0) ? floor($row['total_retak_rp'] / $harga_tr) : 0;
    $pcs_tm = ($harga_tm > 0 && isset($row['total_tm_rp']) && $row['total_tm_rp'] > 0) ? floor($row['total_tm_rp'] / $harga_tm) : 0;
    $pcs_ks = ($harga_ks > 0 && isset($row['total_ks_rp']) && $row['total_ks_rp'] > 0) ? floor($row['total_ks_rp'] / $harga_ks) : 0;
    
    $total_pcs = $pcs_normal + $pcs_retak + $pcs_tm + $pcs_ks;
    
    if ($total_pcs > 0) {
        $conn->query("UPDATE tbl_penjualan_eceran SET pcs_normal = $pcs_normal, pcs_retak = $pcs_retak, pcs_tm = $pcs_tm, pcs_ks = $pcs_ks, total_pcs = $total_pcs WHERE id_eceran = $id");
    }
}

echo "Backfill eceran pcs complete.\n";
?>
