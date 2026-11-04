<?php
$files = glob('application/views/*/list.php');

function findDateCol($headers) {
    $dateIdx = -1;
    foreach ($headers as $idx => $text) {
        $text = strtolower(trim($text));
        if ($text === 'tanggal' || $text === 'tgl' || 
            strpos($text, 'tanggal masuk') !== false || strpos($text, 'tgl masuk') !== false ||
            strpos($text, 'tanggal input') !== false || strpos($text, 'tgl input') !== false ||
            strpos($text, 'tanggal penjualan') !== false || strpos($text, 'tgl penjualan') !== false ||
            strpos($text, 'tanggal bayar') !== false || strpos($text, 'tgl bayar') !== false ||
            strpos($text, 'tanggal pinjam') !== false || strpos($text, 'tgl pinjam') !== false ||
            strpos($text, 'tanggal mati') !== false || strpos($text, 'tgl mati') !== false ||
            strpos($text, 'tanggal berlaku') !== false || strpos($text, 'tgl berlaku') !== false) {
            $dateIdx = $idx;
            break;
        }
    }
    if ($dateIdx === -1) {
        foreach ($headers as $idx => $text) {
            $text = strtolower(trim($text));
            if (strpos($text, 'tanggal') !== false || strpos($text, 'tgl') !== false) {
                $dateIdx = $idx;
                break;
            }
        }
    }
    return $dateIdx;
}

foreach ($files as $f) {
    $content = file_get_contents($f);
    if (strpos($content, 'datatable') === false) continue;
    
    // Extract headers
    preg_match('/<thead>([\s\S]*?)<\/thead>/', $content, $mHead);
    if (!$mHead) {
        echo "$f: NO THEAD FOUND!\n";
        continue;
    }
    preg_match_all('/<th[^>]*>([\s\S]*?)<\/th>/', $mHead[1], $mTh);
    $headers = array_map('strip_tags', $mTh[1]);
    $colIdx = findDateCol($headers);
    $colName = ($colIdx !== -1 && isset($headers[$colIdx])) ? trim($headers[$colIdx]) : 'NONE';
    echo "$f => ColIdx: $colIdx ($colName) | Total Headers: " . count($headers) . "\n";
}
