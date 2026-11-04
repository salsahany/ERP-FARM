<?php
$conn = new mysqli('localhost', 'root', '', 'db_peternakan');
$res = $conn->query('SELECT username, password FROM tbl_user');
while ($row = $res->fetch_assoc()) {
    echo $row['username'] . ' : ' . $row['password'] . "\n";
}
?>
