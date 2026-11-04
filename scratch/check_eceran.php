<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
$result = $conn->query("DESCRIBE tbl_penjualan_eceran");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
