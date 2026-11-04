<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Alter tbl_pakan_masuk
$sql1 = "ALTER TABLE tbl_pakan_masuk 
         ADD COLUMN status_pembayaran ENUM('Lunas', 'Hutang') DEFAULT 'Lunas',
         ADD COLUMN jumlah_dibayar BIGINT(20) DEFAULT 0,
         ADD COLUMN sisa_tagihan BIGINT(20) DEFAULT 0";
$conn->query($sql1);

// Set existing data to Lunas
$sql2 = "UPDATE tbl_pakan_masuk SET status_pembayaran = 'Lunas', jumlah_dibayar = total_harga, sisa_tagihan = 0";
$conn->query($sql2);

// Create tbl_hutang_pembayaran
$sql3 = "CREATE TABLE IF NOT EXISTS tbl_hutang_pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_input VARCHAR(64) NOT NULL,
    tgl_pembayaran DATE NOT NULL,
    nominal_bayar BIGINT(20) NOT NULL,
    keterangan VARCHAR(255)
)";
$conn->query($sql3);

echo "Database migrations for Hutang Supplier Pakan applied successfully.\n";
$conn->close();
?>
