<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            
            <form action="<?php echo site_url('telur/tambah') ?>" method="post" class="form-horizontal">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Input Data</strong> Produksi Harian</h3>
                        <ul class="panel-controls">
                            <li><a href="<?php echo site_url('telur') ?>"><span class="fa fa-times"></span></a></li>
                        </ul>
                    </div>
                    <div class="panel-body">
                        <p>Lengkapi semua data di bawah ini untuk menambahkan data produksi harian.</p>
                        
                        <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="panel-body"> 
                        
                        <div class="row">
                            
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Tanggal Input</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                            <input type="text" class="form-control datepicker" value="<?= date('Y-m-d'); ?>" name="tgl_input" id="tanggal">
                                        </div>
                                        <span class="help-block">Tanggal saat data diinput</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Kandang</label>
                                    <div class="col-md-9"> 
                                        <select class="form-control select" name="id_kandang" id="kandang">
                                        <?php foreach ($kandangs as $kandang): ?>
                                            <option value="<?= $kandang->id_kandang ?>"><?= $kandang->nama_kandang ?></option>
                                        <?php endforeach; ?>
                                        </select>
                                        <span class="help-block">Pilih kandang yang akan diinput</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Tanggal CI</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                            <input type="text" class="form-control datepicker" value="" name="tgl_ci" id="tanggal_ci">
                                        </div>
                                        <span class="help-block">Tanggal Chick-In (Ayam Masuk)</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Umur (Hari)</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="umur" id="umur" required/>
                                        <span class="help-block">Umur ayam saat ini dalam hari</span>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Jumlah Mati</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="mati" id="jumlah_mati" required/>
                                        <span class="help-block">Jumlah ayam yang mati hari ini</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Populasi Akhir</label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control" name="populasi" id="populasi_akhir" required/>
                                        <span class="help-block">Sisa populasi ayam di kandang</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Bagus (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_sehat" required/>
                                        <span class="help-block">Jumlah butir telur kondisi bagus</span>
                                    </div>
                                </div>
                                
                                    <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Retak (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_cacat" required/>
                                        <span class="help-block">Jumlah butir telur kondisi cacat/retak</span>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Medium (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_tm" required/>
                                        <span class="help-block">Jumlah butir telur ukuran medium</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Kecil (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_ks" required/>
                                        <span class="help-block">Jumlah butir telur ukuran kecil</span>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Telur Putih (Butir)</label>
                                    <div class="col-md-9">
                                        <input type="number" oninput="kalkulasiButir()" class="form-control" name="telur_putih" required/>
                                        <span class="help-block">Jumlah butir telur putih (jika ada)</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Jumlah Telur</label>
                                    <div class="col-md-9">
                                        <input type="number" id="kalkulasi" class="form-control" name="kalkulasi_butir" readonly/>
                                        <span class="help-block">Total dari telur sehat, cacat, dan putih</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Berat Telur (Kg)</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="berat_kg" required/>
                                        <span class="help-block">Total berat telur (Kg)</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                <label class="col-md-3 control-label">Total Telur Seluruh Kandang</label>
                                <div class="col-md-9">
                               <input type="number" class="form-control" id="total_seluruh_kandang" name="total_seluruh_kandang" readonly/>
                                <span class="help-block">Total telur dari semua kandang hari ini</span>
                                </div>
                                </div>
                

                                    <div class="form-group">
                                    <label class="col-md-3 control-label">Persentase</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="persentase" value="-"/>
                                        <span class="help-block">Jumlah telur/Populasi</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                   <label class="col-md-3 control-label">Obat/Vitamin</label>
                                   <div class="col-md-9"> 
                                       <select name="obat" id="obat" class="form-control">
                                        <option value="">-- Pilih Obat/Vitamin --</option>
                                           <?php foreach ($list_vitamin as $vitamin) : ?>
                                               <option value="<?= $vitamin->merk; ?>">
                                                   <?= $vitamin->merk; ?>
                                               </option>
                                           <?php endforeach; ?>
                                       </select>
                                       <small class="form-text text-muted">Jenis obat/vitamin yang diberikan</small>
                                   </div>
                                </div>
                                 <div class="form-group">
                                    <label class="col-md-3 control-label">Pakan (Kg)</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="pakan" required/>
                                        <span class="help-block">Jumlah pakan yang diberikan (Kg)</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">ESTFI</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="est_fi"/>
                                        <span class="help-block">Estimated Feed Intake (jika ada)</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Mandi</label>
                                    <div class="col-md-9"> 
                                        <select class="form-control select" name="mandi">
                                            <option value="YA">YA</option>
                                            <option value="TIDAK">TIDAK</option>
                                        </select>
                                        <span class="help-block">Apakah kandang dimandikan/dibersihkan</span>
                                    </div>
                                </div>

                                <input type="hidden" name="id_user" value="<?= $this->session->userdata('id_user') ?>" />

                            </div>
                            
                        </div>

                    </div>
                    <div class="panel-footer">
                        <button type="reset" class="btn btn-default">Bersihkan Form</button>
                        <button type="submit" class="btn btn-primary pull-right">Simpan</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div> 
    
</div>

<?php $this->load->view('_parts/javascript')?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-select.js') ?>"></script>
<script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap-datepicker.js') ?>"></script>

<script type="text/javascript">

    // Fungsi kalkulasi butir (di luar document.ready agar bisa dipanggil 'oninput')
    function kalkulasiButir(){
        let num1 = document.getElementsByName("telur_sehat")[0].value;
        let num2 = document.getElementsByName("telur_cacat")[0].value;
        let num3 = document.getElementsByName("telur_putih")[0].value;
        let num4 = document.getElementsByName("telur_tm")[0].value;
        let num5 = document.getElementsByName("telur_ks")[0].value;
        let sum = Number(num1) + Number(num2) + Number(num3) + Number(num4) + Number(num5);
        document.getElementsByName("kalkulasi_butir")[0].value = sum;
    }

    // Kode AJAX (di dalam document.ready)
    $(document).ready(function() {
        
        // Ambil elemen berdasarkan ID yang sudah kita tambahkan
        var el_tanggal = $('#tanggal');
        var el_kandang = $('#kandang');
        var el_tanggal_ci = $('#tanggal_ci');
        var el_umur = $('#umur');
        var el_jumlah_mati = $('#jumlah_mati');
        var el_populasi_akhir = $('#populasi_akhir');
        var el_total_kandang = $('#total_seluruh_kandang');

        function fetchData() {
            var tanggal = el_tanggal.val();
            var id_kandang = el_kandang.val();

            if (tanggal && id_kandang) {
                
                el_umur.val('Memuat...');
                el_tanggal_ci.val('Memuat...');
                el_jumlah_mati.val('Memuat...');
                el_populasi_akhir.val('Memuat...');

                $.ajax({
                    url: "<?= base_url('telur/get_data_kandang_ajax'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        tanggal: tanggal,
                        id_kandang: id_kandang
                    },
                    success: function(response) {
                        el_tanggal_ci.val(response.tanggal_ci);
                        el_umur.val(response.umur_sekarang);
                        el_jumlah_mati.val(response.jumlah_mati);
                        el_populasi_akhir.val(response.populasi_akhir);
                    },
                    error: function() {
                        alert('Gagal mengambil data. Periksa controller Telur.php');
                        el_umur.val('');
                        el_tanggal_ci.val('');
                        el_jumlah_mati.val('');
                        el_populasi_akhir.val('');
                    }
                });
            }
        }

       // --- TAMBAHKAN FUNGSI BARU INI ---
        function fetchTotalTelurHarian() {
            var tanggal = el_tanggal.val();
            if (tanggal) {
                el_total_kandang.val('Menghitung...');
                $.ajax({
                    url: "<?= base_url('telur/get_total_telur_harian_ajax'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: { tanggal: tanggal },
                    success: function(response) {
                        // '|| 0' untuk menampilkan 0 jika datanya null
                        el_total_kandang.val(response.total_telur_hari_ini || 0); 
                    },
                    error: function() {
                        el_total_kandang.val('Error');
                    }
                });
            }
        }
        // ---------------------------------

        // --- UBAH BAGIAN TRIGGER INI ---
        // Panggil fungsi saat Tanggal atau Kandang berubah
        el_tanggal.on('change', function() {
            fetchData(); // Panggil fungsi data per kandang
            fetchTotalTelurHarian(); // Panggil fungsi total harian
        });
        
        el_kandang.on('change', fetchData);
        // ---------------------------------

        // Panggil fungsi total saat halaman pertama kali dimuat
        fetchTotalTelurHarian();
    });
</script>

<?php $this->load->view('_parts/footer')?>