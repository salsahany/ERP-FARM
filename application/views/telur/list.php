<?php $this->load->view('_parts/header')?>
 <!-- PAGE TITLE -->
                <div class="page-title">                    
                    <h2><span class="fa fa-arrow-circle-o-left"></span> Data Produksi Harian</h2>
                </div>
                <!-- END PAGE TITLE -->                
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                
                    
                    
                    <div class="row">
                        <div class="col-md-12">
                            
                            <!-- START DATATABLE EXPORT -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                <div class="card-header">
                                    <a class="btn btn-success btn-condensed" href="<?php echo site_url('telur/tambah') ?>"><i class="fa fa-plus"></i> Input Telur Harian</a>
                                    <a class="btn btn-info btn-condensed" href="<?php echo site_url('telur/laporan') ?>"><i class="fa fa-book"></i> Laporan Telur Harian</a>
                                </div>
                                    <div class="btn-group pull-right">
                                        <button class="btn btn-danger dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i> Export Data</button>
                                        <ul class="dropdown-menu">
                                            <li class="divider"></li>
                                            <li><a href="#" onClick ="$('#telur').tableExport({type:'csv',escape:'false'});"><img src='<?php echo base_url('img/icons/csv.png') ?>' width="24"/> CSV</a></li>
                                            <li class="divider"></li>
                                            <li><a href="#" onClick ="$('#telur').tableExport({type:'excel',escape:'false'});"><img src='<?php echo base_url('img/icons/xls.png') ?>' width="24"/> XLS</a></li>
                                            <li class="divider"></li>
                                            <li><a href="#" onClick ="$('#telur').tableExport({type:'pdf',escape:'false'});"><img src='<?php echo base_url('img/icons/pdf.png') ?>' width="24"/> PDF</a></li>
                                        </ul>
                                    </div>                                    
                                    
                                </div>
                                <div class="panel-body">
                                    <?php if ($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success" role="alert">
                                            <?php echo $this->session->flashdata('success'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php echo $this->session->flashdata('error'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="table-responsive">
                                        <table id="telur" class="table datatable">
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
                                                    <th>Sehat (Butir)</th>
                                                    <th>Cacat (Butir)</th>
                                                    <th>Putih (Butir)</th>
                                                    <th>Jumlah Telur (Butir)</th>
                                                    <th>Total (Butir)</th>
                                                    <th>HDP (%)</th>
                                                    <th>FCR</th>
                                                    <th>Obat</th>
                                                    <th>Pakan (Kg)</th>
                                                    <th>ESTFI</th>
                                                    <th>Mandi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($telurs as $telur): ?>
                                                <tr>
                                                    <td><?= $telur->id_input ?></td>
                                                    <td><?= $telur->tgl_input ?></td>
                                                    <td><?= $telur->nama ?></td>
                                                    <td><?= $telur->nama_kandang ?></td>
                                                    <td><?= $telur->tgl_ci ?></td>
                                                    <td><?= $telur->umur ?></td>                
                                                    <td><?= $telur->mati ?></td>
                                                    <td><?= $telur->populasi ?></td>
                                                    <td><?= $telur->telur_sehat ?></td>
                                                    <td><?= $telur->telur_cacat ?></td>
                                                    <td><?= $telur->telur_putih ?></td>
                                                    <td><?= $telur->kalkulasi_butir ?></td>
                                                    <td><?= $telur->total ?></td>
                                                    <td><span class="label label-success"><?= $telur->persentase ?>%</span></td>
                                                    <td><span class="label label-info"><?= $telur->fcr ?></span></td>
                                                    <td><?= $telur->obat ?></td>
                                                    <td><?= $telur->pakan ?></td>
                                                    <td><?= $telur->est_fi ?></td>
                                                    <td><?= $telur->mandi ?></td>
                                                    <td width="250">
                                                        <?php $tglIn = $telur->tgl_input;$tglNow = date('Y-m-d'); if ($tglIn !== $tglNow) {echo "<p align='center'><b>Arsip</b></p>";}; ?>
                                                        <a <?php   $tglIn = $telur->tgl_input;$tglNow = date('Y-m-d');
                                                     if ($tglIn !== $tglNow) {echo "style='display: none';";}; ?> href="<?php echo site_url('telur/ubah/'.$telur->id_input) ?>"
                                                        class="btn btn-small"><i class="fa fa-edit"></i> Ubah</a>
                                                        <a style='display: none' onclick="deleteConfirm('<?php echo site_url('telur/hapus/'.'?jumlah='.$telur->jumlah . '?tgl_update='.date('Y-m-d') . '?merk='. $telur->merk) ?>')"
                                                        href="#!" class="btn btn-small text-danger"><i class="fa fa-trash"></i> Hapus</a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>                                    
                                    </div>
                                </div>
                            </div>
                            <!-- END DATATABLE EXPORT -->                            

                        </div>
                    </div>

                </div>         
                <!-- END PAGE CONTENT WRAPPER -->
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->    
        <?php $this->load->view('_parts/javascript')?> 
        <?php $this->load->view('_parts/js_table')?> 
        <script>
            $(document).ready(function() {
                setTimeout(function() {
                    $(".alert").fadeOut(1000, function(){
                        $(this).remove();
                    });
                }, 3000);
            });

            if($(".datatable").length > 0){                
                $(".datatable").dataTable({order: [[0, 'desc']]});
                $(".datatable").on('page.dt',function () {
                    onresize(100);
                });
            }
            function deleteConfirm(url){
                $('#btn-delete').attr('href', url);
                $('#deleteModal').modal();
            }
        </script>
        <?php $this->load->view("_parts/modal") ?>
        <?php $this->load->view('_parts/footer')?> 