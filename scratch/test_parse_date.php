<?php
// Test date parsing logic in PHP representing JS regex
$samples = [
    '2026-10-15',
    '2026-09-24 10:20:00',
    '15-10-2026',
    '15-10-2026 14:30',
    '15/10/2026',
    '15 Oct 2026',
    '15 Okt 2026',
    '01 Januari 2025',
    '29 Des 2024'
];

function parseDate($str) {
    $str = trim(strip_tags($str));
    // 1. YYYY-MM-DD
    if (preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})/', $str, $m)) {
        return sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
    }
    // 2. DD-MM-YYYY
    if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})/', $str, $m)) {
        return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
    }
    // 3. DD Month YYYY
    if (preg_match('/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})/', $str, $m)) {
        $months = [
            'jan' => '01', 'feb' => '02', 'mar' => '03', 'apr' => '04',
            'mei' => '05', 'may' => '05', 'jun' => '06', 'jul' => '07',
            'agu' => '08', 'aug' => '08', 'sep' => '09', 'okt' => '10',
            'oct' => '10', 'nov' => '11', 'des' => '12', 'dec' => '12'
        ];
        $key = strtolower(substr($m[2], 0, 3));
        $mon = isset($months[$key]) ? $months[$key] : '01';
        return sprintf('%04d-%02d-%02d', $m[3], $mon, $m[1]);
    }
    return null;
}

foreach ($samples as $s) {
    echo "$s => " . parseDate($s) . "\n";
}
