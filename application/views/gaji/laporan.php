<?php $this->load->view('_parts/header')?>
    <div class="page-title">                    
        <h2><span class="fa fa-file-text"></span> Laporan Penggajian Karyawan</h2>
    </div>
    <div class="page-content-wrap">
        <div class="container">
            <div class="card-header">
                <h4><a href="<?php echo site_url('gaji') ?>"><i class="fa fa-arrow-left"></i> Data Penggajian</a></h4>
            </div>
            <br>
            <form method="get" action="">
                <div class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Filter Berdasarkan</label>
                        <div class="col-md-3">
                            <select class="form-control select" name="filter" id="filter">
                                <option value="">Pilih</option>
                                <option value="1">Per Tanggal</option>
                                <option value="2">Per Bulan</option>
                                <option value="3">Per Tahun</option>
                                <option value="4">Interval</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="form-tanggal" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Tanggal</label>
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="text" class="form-control datepicker input-tanggal" autocomplete="off" name="tanggal" id="tanggal" value="<?= date('Y-m-d'); ?>">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="form-bulan" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Bulan</label>
                        <div class="col-md-3">
                            <select class="form-control select" name="bulan">
                                <option value="">Pilih</option>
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

                <div id="form-tahun" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Tahun</label>
                        <div class="col-md-3">
                            <select class="form-control select" name="tahun">
                                <option value="">Pilih</option>
                                <?php foreach ($option_tahun as $data) { 
                                    echo '<option value="' . $data->tahun . '">' . $data->tahun . '</option>';
                                } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="form-interval" class="form-group">
                    <div class="row">
                        <label class="col-md-2 control-label">Pilih Interval Tanggal</label>
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" autocomplete="off" name="tgl_awal" id="tgl_awal" value="<?= date('Y-m-d'); ?>">
                                <span class="input-group-addon add-on"> - </span>
                                <input type="text" class="form-control datepicker" autocomplete="off" name="tgl_akhir" id="tgl_akhir" value="<?= date('Y-m-d'); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <button class="btn btn-success" type="submit">Tampilkan</button>
                    <a class="btn btn-primary" href="<?php echo base_url('gaji/laporan'); ?>">Reset Filter</a>
                    <a class="btn btn-info" href="<?php echo $url_cetak; ?>" target="blank">CETAK PDF</a>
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
                            <div class="btn-group pull-right">
                                <button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
                                <ul class="dropdown-menu">
                                    <li><a href="#" onClick ="$('#laporan-gaji').tableExport({type:'csv',escape:'false'});"><img src='<?php echo base_url('img/icons/csv.png') ?>' width="24"/> CSV</a></li>
                                    <li><a href="#" onClick ="$('#laporan-gaji').tableExport({type:'excel',escape:'false'});"><img src='<?php echo base_url('img/icons/xls.png') ?>' width="24"/> XLS</a></li>
                                    <li><a href="#" onClick ="$('#laporan-gaji').tableExport({type:'pdf',escape:'false'});"><img src='<?php echo base_url('img/icons/pdf.png') ?>' width="24"/> PDF</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="laporan-gaji" class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Bayar</th>
                                            <th>Nama Pegawai</th>
                                            <th>Jabatan</th>
                                            <th>Gaji Pokok</th>
                                            <th>Potongan Kasbon</th>
                                            <th>Total Diterima</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach ($laporan as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d-m-Y H:i', strtotime($row->tanggal_bayar)) ?></td>
                                            <td><?= $row->nama ?></td>
                                            <td><?= $row->jabatan ?></td>
                                            <td>Rp <?= number_format($row->gaji_pokok, 0, ',', '.') ?></td>
                                            <td>Rp <?= number_format($row->total_kasbon, 0, ',', '.') ?></td>
                                            <td><strong>Rp <?= number_format($row->gaji_bersih, 0, ',', '.') ?></strong></td>
                                        </tr>
                                        <?php endforeach; ?>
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
