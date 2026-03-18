<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penggajian Karyawan</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2, h3 {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Laporan Penggajian Karyawan</h2>
    <p class="text-center"><?php echo $ket; ?></p>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;" class="text-center">Tanggal Bayar</th>
                <th style="width: 20%;" class="text-center">Nama Pegawai</th>
                <th style="width: 13%;" class="text-center">Jabatan</th>
                <th style="width: 15%;" class="text-center">Gaji Pokok</th>
                <th style="width: 17%;" class="text-center">Potongan Kasbon</th>
                <th style="width: 18%;" class="text-center">Total Diterima</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(!empty($laporan)):
                $no = 1; 
                $total_gaji_pokok = 0;
                $total_kasbon = 0;
                $total_bersih = 0;
                
                foreach ($laporan as $row): 
                    $total_gaji_pokok += $row->gaji_pokok;
                    $total_kasbon += $row->total_kasbon;
                    $total_bersih += $row->gaji_bersih;
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row->tanggal_bayar)) ?></td>
                <td><?= $row->nama ?></td>
                <td><?= $row->jabatan ?></td>
                <td class="text-right">Rp <?= number_format($row->gaji_pokok, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($row->total_kasbon, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($row->gaji_bersih, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" class="text-right"><b>GRAND TOTAL</b></td>
                <td class="text-right"><b>Rp <?= number_format($total_gaji_pokok, 0, ',', '.') ?></b></td>
                <td class="text-right"><b>Rp <?= number_format($total_kasbon, 0, ',', '.') ?></b></td>
                <td class="text-right"><b>Rp <?= number_format($total_bersih, 0, ',', '.') ?></b></td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">Data tidak tersedia</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
