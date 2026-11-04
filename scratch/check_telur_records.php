<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'db_peternakan');
$res = $conn->query("SELECT * FROM tbl_telur_harian2 ORDER BY tgl_input DESC LIMIT 10");
while($row = $res->fetch_assoc()) {
    echo json_encode($row) . "\n";
}
