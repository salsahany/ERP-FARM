<?php
$files = glob('application/views/*/list.php');
foreach ($files as $f) {
    $c = file_get_contents($f);
    $has_js_table = strpos($c, '_parts/js_table') !== false ? 'YES' : 'NO';
    $has_datatable = strpos($c, 'datatable') !== false ? 'YES' : 'NO';
    echo "$f | js_table: $has_js_table | datatable: $has_datatable\n";
}
