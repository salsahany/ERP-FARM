<?php
$content = file_get_contents('js/plugins/datatables/jquery.dataTables.min.js');
echo substr($content, 0, 500);
