<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Alter tbl_penjualan_eceran
$sql1 = "ALTER TABLE tbl_penjualan_eceran 
         ADD COLUMN pcs_normal INT DEFAULT 0,
         ADD COLUMN pcs_tm INT DEFAULT 0,
         ADD COLUMN pcs_ks INT DEFAULT 0,
         ADD COLUMN pcs_retak INT DEFAULT 0,
         ADD COLUMN total_pcs INT DEFAULT 0";
$conn->query($sql1);

echo "Database migrations for eceran applied successfully.\n";
$conn->close();
?>
