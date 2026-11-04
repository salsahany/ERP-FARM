<?php
$conn = new mysqli('localhost', 'root', '', 'db_peternakan');
$res = $conn->query('SELECT username, password FROM tbl_pegawai');
while ($row = $res->fetch_assoc()) {
    echo $row['username'] . ' : ' . $row['password'] . "\n";
}
?>
