<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
echo "=== PENJUALAN ECERAN ===\n";
$res = $conn->query("SELECT * FROM tbl_penjualan_eceran ORDER BY id_eceran DESC LIMIT 5");
while($r = $res->fetch_assoc()) {
    echo json_encode($r) . "\n";
}

echo "\n=== PENJUALAN GROSIR ===\n";
$res = $conn->query("SELECT * FROM tbl_penjualan_grosir ORDER BY id_grosir DESC LIMIT 5");
while($r = $res->fetch_assoc()) {
    echo json_encode($r) . "\n";
}
