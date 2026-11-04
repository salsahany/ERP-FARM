<?php $this->load->view('_parts/header')?>
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Laporan Penjualan Eceran</h2>
    </div>
    
    <div class="page-content-wrap">
        <div class="container">
            <div class="card-header">
                <h4><a href="<?php echo site_url('penjualan_eceran') ?>"><i class="fa fa-arrow-left"></i> Data Penjualan Eceran</a></h4>
            </div>
            <br>
            
            <form method="get" action="">
                <div class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Filter Berdasarkan</label>
                        <div class="col-md-3">
                            <select name="filter" id="filter" class="form-control select" >
                                <option value="">-- Pilih Filter --</option>
                                <option value="1">Per Tanggal</option>
                                <option value="2">Per Bulan</option>
                                <option value="3">Per Tahun</option>
                                <option value="4">Interval</option>
                            </select> 
                        </div>
                    </div>
                </div>
                
                <!-- Filter Tanggal -->
                <div id="form-tanggal" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Tanggal</label>
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="text" name="tanggal" class="form-control datepicker" autocomplete="off" value="<?= date('Y-m-d'); ?>" />
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                 <!-- Filter Bulan -->
                 <div id="form-bulan" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Bulan</label>
                        <div class="col-md-3">
                            <select name="bulan" class="form-control select" >
                                <option value="">-- Pilih Bulan --</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select> 
                        </div>
                    </div>
                </div>
                

                 <!-- Filter Tahun -->
                 <div id="form-tahun" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Tahun</label>
                        <div class="col-md-3">
                            <select name="tahun" class="form-control select" >
                                <option value="">-- Pilih Tahun --</option>
                                <?php foreach($option_tahun as $data){ ?>
                                    <option value="<?php echo $data->tahun; ?>"><?php echo $data->tahun; ?></option>
                                <?php } ?>
                            </select> 
                        </div>
                    </div>
                </div>
                
                 <!-- Filter Interval -->
                 <div id="form-interval" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Pilih Interval Tanggal</label>
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="text" name="tgl_awal" class="form-control datepicker" autocomplete="off" value="<?= date('Y-m-d'); ?>" />
                                <span class="input-group-addon add-on"> - </span>
                                <input type="text" name="tgl_akhir" class="form-control datepicker" autocomplete="off" value="<?= date('Y-m-d'); ?>" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <button type="submit" class="btn btn-success">Tampilkan</button>
                    <a href="<?php echo base_url('penjualan_eceran/laporan'); ?>" class="btn btn-primary">Reset Filter</a>
                    <?php if( ! empty($penjualan)){ ?>
                    <a href="<?php echo $url_cetak; ?>" target="_blank" class="btn btn-info">CETAK PDF</a>
                    <?php } ?>
                </div>
            
            </form>
            <br>

            <div class="row">
                <h3><?php echo $ket; ?></h3>
            </div>
        </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                             <!-- Keeping empty heading or title if needed -->
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table datatable table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Total (Rp)</th>
                                            <th>Retak (Rp)</th>
                                            <th>Medium (Rp)</th>
                                            <th>Kecil (Rp)</th>
                                            <th>Pcs Terjual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if( ! empty($penjualan)){
                                            $no = 1;
                                            $total_rp = 0;
                                            $total_retak = 0;
                                            $total_tm = 0;
                                            $total_ks = 0;
                                            $total_all_pcs = 0;

                                            foreach($penjualan as $data){
                                                $tgl = date('d-m-Y', strtotime($data->tgl_penjualan));
                                                
                                                $total_rp += $data->total_rp;
                                                $total_retak += $data->total_retak_rp;
                                                $total_tm += $data->total_tm_rp;
                                                $total_ks += $data->total_ks_rp;
                                                $total_all_pcs += $data->total_pcs;

                                                echo "<tr>";
                                                echo "<td>".$no."</td>";
                                                echo "<td>".$tgl."</td>";
                                                echo "<td>Rp ".number_format($data->total_rp, 0, ',', '.')."</td>";
                                                echo "<td>Rp ".number_format($data->total_retak_rp, 0, ',', '.')."</td>";
                                                echo "<td>Rp ".number_format($data->total_tm_rp, 0, ',', '.')."</td>";
                                                echo "<td>Rp ".number_format($data->total_ks_rp, 0, ',', '.')."</td>";
                                                echo "<td>".number_format($data->total_pcs, 0, ',', '.')." btr</td>";
                                                echo "</tr>";
                                                $no++;
                                            }

                                            echo "<tfoot>";
                                            echo "<tr style='font-weight:bold; background-color:#f5f5f5;'>";
                                            echo "<td colspan='2' class='text-right'>GRAND TOTAL</td>";
                                            echo "<td>Rp ".number_format($total_rp, 0, ',', '.')."</td>";
                                            echo "<td>Rp ".number_format($total_retak, 0, ',', '.')."</td>";
                                            echo "<td>Rp ".number_format($total_tm, 0, ',', '.')."</td>";
                                            echo "<td>Rp ".number_format($total_ks, 0, ',', '.')."</td>";
                                            echo "<td>".number_format($total_all_pcs, 0, ',', '.')." btr</td>";
                                            echo "</tr>";
                                            echo "</tfoot>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                                    
        </div>            
    </div>

<?php $this->load->view('_parts/javascript')?>
<?php $this->load->view('_parts/js_table')?>
<?php $this->load->view('_parts/js_laporan')?>
<?php $this->load->view('_parts/footer')?>
