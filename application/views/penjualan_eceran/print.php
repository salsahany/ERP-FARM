<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan Eceran</title>
    <style>
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .bg-gray { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 class="text-center">LAPORAN PENJUALAN ECERAN</h2>
    <h4 class="text-center"><?php echo $ket; ?></h4>
    <hr>
    <table class="table">
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">Tanggal</th>
                <th width="120">Total (Rp)</th>
                <th width="120">Retak (Rp)</th>
                <th width="120">Telur Medium (Rp)</th>
                <th width="120">Telur Kecil (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if( ! empty($penjualan)){
                $no = 1;
                $total_global_rp = 0;
                $total_global_retak = 0;
                $total_global_tm = 0;
                $total_global_ks = 0;

                foreach($penjualan as $data){
                    $tgl = date('d-m-Y', strtotime($data->tgl_penjualan));
                    
                    $total_global_rp += $data->total_rp;
                    $total_global_retak += $data->total_retak_rp;
                    $total_global_tm += $data->total_tm_rp;
                    $total_global_ks += $data->total_ks_rp;

                    echo "<tr>";
                    echo "<td>".$no."</td>";
                    echo "<td>".$tgl."</td>";
                    echo "<td>Rp ".number_format($data->total_rp, 0, ',', '.')."</td>";
                    echo "<td>Rp ".number_format($data->total_retak_rp, 0, ',', '.')."</td>";
                    echo "<td>Rp ".number_format($data->total_tm_rp, 0, ',', '.')."</td>";
                    echo "<td>Rp ".number_format($data->total_ks_rp, 0, ',', '.')."</td>";
                    echo "</tr>";
                    $no++;
                }
                
                 echo "<tr class='bg-gray'>";
                    echo "<td colspan='2' class='text-right font-bold'>GRAND TOTAL</td>";
                    echo "<td class='font-bold'>Rp ".number_format($total_global_rp, 0, ',', '.')."</td>";
                    echo "<td class='font-bold'>Rp ".number_format($total_global_retak, 0, ',', '.')."</td>";
                    echo "<td class='font-bold'>Rp ".number_format($total_global_tm, 0, ',', '.')."</td>";
                    echo "<td class='font-bold'>Rp ".number_format($total_global_ks, 0, ',', '.')."</td>";
                    echo "</tr>";

            }else{
                echo "<tr><td colspan='6' class='text-center'>Data tidak ada</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
