<?php $this->load->view('_parts/head-rpt')?>
    /* Override default fixed width and 20% td width so all 18 columns fit */
    table { width: 100% !important; max-width: 100%; table-layout: auto !important; }
    table td { width: auto !important; font-size: 11px !important; padding: 4px !important; word-wrap: normal !important; text-align: center; }
    table th { width: auto !important; font-size: 12px !important; padding: 5px !important; text-align: center; }
</style>
</head>
<body>
    <h2 style="text-align: center;">Laporan Transaksi Telur Harian</h2>
    <b><h3 style="text-align: center;"><?php echo $ket; ?></h3></b><br />
    
    <table id="telur" border="1" style="width: 100%;">
            <thead>
                <tr>
                    <th>Id Input</th>
                    <th>Tanggal Input</th>
                    <th>Penanggung Jawab</th>
                    <th>Kandang</th>
                    <th>CI</th>
                    <th>umur</th>
                    <th>mati</th>
                    <th>populasi</th>
                </tr>
            </thead>
            <tbody>
            <?php  if( ! empty($telur)){ ?>
                <?php foreach ($telur as $data): ?>
                    <?php $tgl = date('d-m-Y', strtotime($data->tgl_input)) ?>
                <tr>
                    <td><?= $data->id_input ?></td>
                    <td><?= $tgl ?></td>
                    <td><?= $data->nama ?></td>
                    <td><?= $data->nama_kandang ?></td>
                    <td><?= $data->tgl_ci ?></td>
                    <td><?= $data->umur ?></td>
                    <td><?= $data->mati ?></td>
                    <td><?= $data->populasi ?></td>
                </tr>
            <?php endforeach; ?>
        <?php }  ?>
        </tbody>
    </table>

    <!-- Page break for the second half of the columns -->
    <div style="page-break-before: always;"></div>

    <h2 style="text-align: center;">Laporan Transaksi Telur Harian (Lanjutan)</h2>
    <b><h3 style="text-align: center;"><?php echo $ket; ?></h3></b><br />

    <table id="telur2" border="1" style="width: 100%;">
            <thead>
                <tr>
                    <th>Tanggal Input</th>
                    <th>Kandang</th>
                    <th>Sehat (Butir)</th>
                    <th>Cacat (Butir)</th>
                    <th>Putih (Butir)</th>
                    <th>Jumlah Telur (Butir)</th>
                    <th>Total (Butir)</th>
                    <th>persentase</th>
                    <th>obat</th>
                    <th>pakan</th>
                    <th>ESTFI</th>
                    <th>Mandi</th>
                </tr>
            </thead>
            <tbody>
            <?php  if( ! empty($telur)){ ?>
                <?php foreach ($telur as $data): ?>
                    <?php $tgl = date('d-m-Y', strtotime($data->tgl_input)) ?>
                <tr>
                    <td><?= $tgl ?></td>
                    <td><?= $data->nama_kandang ?></td>
                    <td><?= $data->telur_sehat ?></td>
                    <td><?= $data->telur_cacat ?></td>
                    <td><?= $data->telur_putih ?></td>
                    <td><?= $data->kalkulasi_butir ?></td>
                    <td><?= $data->total ?></td>
                    <td><?= $data->persentase ?></td>
                    <td><?= $data->obat ?></td>
                    <td><?= $data->pakan ?></td>
                    <td><?= $data->est_fi ?></td>
                    <td><?= $data->mandi ?></td>
                </tr>
            <?php endforeach; ?>
        <?php }  ?>
        </tbody>
    </table>  
</body>
</html>