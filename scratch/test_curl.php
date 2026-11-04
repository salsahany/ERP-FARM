<?php
// Simulate HTTP GET request to http://localhost/FARM/index.php/penjualan_grosir
$ch = curl_init('http://localhost/FARM/index.php/penjualan_grosir');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP CODE: " . $httpcode . "\n";
echo "Output length: " . strlen($output) . "\n";
echo "First 500 chars:\n" . substr($output, 0, 500) . "\n";
