<?php
$conn = new mysqli("localhost", "root", "", "db_peternakan");
$res = $conn->query("DESC tbl_pakan_masuk");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
$conn->close();
?>
