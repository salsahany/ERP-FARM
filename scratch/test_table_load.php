<?php
$cookie = __DIR__ . '/cookie.txt';
if (file_exists($cookie)) unlink($cookie);

// 1. Login
$ch = curl_init('http://localhost/FARM/index.php/otentikasi');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
$res = curl_exec($ch);

// Submit login
curl_setopt($ch, CURLOPT_URL, 'http://localhost/FARM/index.php/otentikasi/aksi_login');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'username' => 'admin',
    'password' => '123456'
]));
$res = curl_exec($ch);

// 2. Fetch telur
curl_setopt($ch, CURLOPT_URL, 'http://localhost/FARM/index.php/telur');
curl_setopt($ch, CURLOPT_POST, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$html = curl_exec($ch);
curl_close($ch);

echo "HTML length: " . strlen($html) . "\n";
echo "HTML Snippet:\n" . substr($html, 0, 800) . "\n";
// Check if rows are present in HTML
preg_match_all('/<tr[^>]*>/', $html, $matches);
echo "Total <tr> in HTML: " . count($matches[0]) . "\n";

// Find if any rows inside tbody of #telur
if (preg_match('/<table id="telur"[^>]*>([\s\S]*?)<\/table>/', $html, $m)) {
    echo "Found table #telur!\n";
    preg_match('/<tbody>([\s\S]*?)<\/tbody>/', $m[1], $mb);
    if ($mb) {
        preg_match_all('/<tr>/', $mb[1], $trs);
        echo "Rows in tbody of #telur: " . count($trs[0]) . "\n";
        echo "Sample tbody content:\n" . substr(trim($mb[1]), 0, 500) . "\n";
    }
} else {
    echo "Table #telur NOT found!\n";
}
