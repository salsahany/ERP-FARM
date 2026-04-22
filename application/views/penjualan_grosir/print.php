<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan Grosir</title>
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
    <h2 class="text-center">LAPORAN PENJUALAN GROSIR</h2>
    <h4 class="text-center"><?php echo $ket; ?></h4>
    <hr>
    <table class="table">
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="80">Tanggal</th>
                <th width="120">Nama Pembeli</th>
                <th width="80">Jenis Telur</th>
                <th width="80">Jumlah (Butir)</th>
                <th width="100">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if( ! empty($penjualan)){
                $no = 1;
                $current_week = null;
                $weekly_total = 0;
                $total_global = 0;

                // Urutkan data berdasarkan tanggal ASC untuk perhitungan mingguan yang benar jika diperlukan
                // Secara default query sudah mengurutkan, jadi kita asumsikan urutan sudah benar (DESC atau ASC)
                // Namun untuk subtotal per minggu, biasanya lebih masuk akal jika data urut ASC. 
                // Model saat ini order by DESC, kita bisa reverse arraynya disini atau ubah model.
                // Mari kita reverse agar urutan dari tanggal tua ke muda untuk laporan kronologis.
                $penjualan_asc = array_reverse($penjualan);

                foreach($penjualan_asc as $data){
                    $tgl = date('d-m-Y', strtotime($data->tgl_penjualan));
                    $week_num = date('W', strtotime($data->tgl_penjualan)); // Get week number (ISO-8601)

                    // Jika minggu berubah dan bukan iterasi pertama, tampilkan subtotal
                    if($current_week !== null && $current_week !== $week_num){
                        echo "<tr class='bg-gray'>";
                        echo "<td colspan='5' class='text-right font-bold'>Total Minggu Ke-".$current_week."</td>";
                        echo "<td class='font-bold'>Rp ".number_format($weekly_total, 0, ',', '.')."</td>";
                        echo "</tr>";
                        $weekly_total = 0; // Reset total mingguan
                    }

                    $current_week = $week_num;
                    $weekly_total += $data->total_harga;
                    $total_global += $data->total_harga;
                    
                    echo "<tr>";
                    echo "<td>".$no."</td>";
                    echo "<td>".$tgl."</td>";
                    echo "<td>".$data->nama_pembeli."</td>";
                    echo "<td>".$data->jenis_telur."</td>";
                    echo "<td>".$data->jumlah_butir."</td>";
                    echo "<td>Rp ".number_format($data->total_harga, 0, ',', '.')."</td>";
                    echo "</tr>";
                    $no++;
                }

                // Tampilkan total minggu terakhir
                if($current_week !== null){
                    echo "<tr class='bg-gray'>";
                    echo "<td colspan='5' class='text-right font-bold'>Total Minggu Ke-".$current_week."</td>";
                    echo "<td class='font-bold'>Rp ".number_format($weekly_total, 0, ',', '.')."</td>";
                    echo "</tr>";
                }
                
                // Grand Total Keseluruhan
                 echo "<tr class='bg-gray' style='border-top: 2px solid black;'>";
                    echo "<td colspan='5' class='text-right font-bold'>GRAND TOTAL</td>";
                    echo "<td class='font-bold'>Rp ".number_format($total_global, 0, ',', '.')."</td>";
                    echo "</tr>";

            }else{
                echo "<tr><td colspan='6' class='text-center'>Data tidak ada</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
