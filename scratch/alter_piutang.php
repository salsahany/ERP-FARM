<?php
$conn = new mysqli("localhost", "root", "", "db_peternakan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$queries = [
    // 1. Add columns to tbl_penjualan_grosir
    "ALTER TABLE tbl_penjualan_grosir 
     ADD COLUMN status_pembayaran ENUM('Lunas', 'Hutang') DEFAULT 'Lunas' AFTER total_harga,
     ADD COLUMN jumlah_dibayar INT DEFAULT 0 AFTER status_pembayaran,
     ADD COLUMN sisa_tagihan INT DEFAULT 0 AFTER jumlah_dibayar;",

    // 2. Set existing data to LUNAS
    "UPDATE tbl_penjualan_grosir SET 
     status_pembayaran = 'Lunas', 
     jumlah_dibayar = total_harga, 
     sisa_tagihan = 0;",

    // 3. Create tbl_piutang_pembayaran
    "CREATE TABLE IF NOT EXISTS tbl_piutang_pembayaran (
        id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
        id_grosir INT NOT NULL,
        tgl_pembayaran DATE NOT NULL,
        nominal_bayar INT NOT NULL,
        keterangan VARCHAR(255) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_grosir) REFERENCES tbl_penjualan_grosir(id_grosir) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;"
];

foreach ($queries as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Success: " . substr($sql, 0, 50) . "...\n";
    } else {
        echo "Error: " . $conn->error . "\nSQL: $sql\n";
    }
}

$conn->close();
?>
