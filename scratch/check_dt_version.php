<?php
$content = file_get_contents('js/plugins/datatables/jquery.dataTables.min.js');
if (preg_match('/DataTable\.version\s*=\s*[\'"]([^\'"]+)[\'"]/', $content, $m)) {
    echo "DataTable version: " . $m[1] . "\n";
} elseif (preg_match('/version\s*:\s*[\'"]([0-9\.]+)[\'"]/', $content, $m)) {
    echo "version: " . $m[1] . "\n";
} else {
    echo "version not matched\n";
}
