<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Telur extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Telur_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data["title"] = "Transaksi Telur Harian";
        $data["actor"] = "Telur";
        $data["telurs"] = $this->Telur_model->getRelation();
        $this->load->view('telur/list',$data);
    }

    public function tambah()
    {
        $data["title"] = "Tambah Transaksi Telur Harian";
        $telur = $this->Telur_model;
        $validation = $this->form_validation;
        $validation->set_rules($telur->rules());
        $data["kandangs"]=$this->Telur_model->getKandang();

        // --- PENAMBAHAN UNTUK LANGKAH 1 ---
        $this->load->model('Vitamin_model'); // 1. Memuat model vitamin
        $data["list_vitamin"] = $this->Vitamin_model->getAll(); // 2. Mengambil data vitamin
        // --- AKHIR PENAMBAHAN ---

        if ($validation->run()) {
            $telur->simpan();
            
            // Trigger Stock Recalculation
            $this->load->model('Stok_telur_model');
            $this->Stok_telur_model->recalculateStock($this->input->post('tgl_input'));
            
            $this->session->unset_userdata('error');
            $this->session->set_flashdata('success', 'Berhasil ditambahkan!');
            redirect(site_url('telur'));
        }

        $this->load->view("telur/tambah",$data);
    }

    public function ubah($id = null)
    {
        $data["title"] = "Ubah Transaksi Telur Harian";
        if (!isset($id)) redirect('telur');
        
        $telur = $this->Telur_model;
        $validation = $this->form_validation;
        $validation->set_rules($telur->rules());

        if ($validation->run()) {
            $telur->update();
            $telur->ubahStok();
            
            // Trigger Stock Recalculation
            $this->load->model('Stok_telur_model');
            $this->Stok_telur_model->recalculateStock($this->input->post('tgl_input'));
            
            $this->session->unset_userdata('error');
            $this->session->set_flashdata('success', 'Berhasil diubah!');
        }

        $data["kandangs"]=$this->Telur_model->getKandang();
        $data["telur"] = $telur->getById($id);
        if (!$data["telur"]) show_404();
        
        $this->load->view("telur/ubah", $data);
    }

    public function hapus($id=null)
    {
        if (!isset($id)) show_404();
        
        // Get Date before delete for recalculation
        $existing = $this->Telur_model->getById($id);
        $tgl_input = $existing ? $existing->tgl_input : date('Y-m-d');
        
        if ($existing) {
            $this->db->set('berat', 'GREATEST(0, berat - ' . (float)$existing->berat_kg . ')', FALSE);
            $this->db->set('jumlah', 'GREATEST(0, jumlah - ' . (int)$existing->kalkulasi_butir . ')', FALSE);
            $this->db->update('tbl_telur');
        }

        if ($this->Telur_model->delete($id)) {
            // Trigger Stock Recalculation
            $this->load->model('Stok_telur_model');
            $this->Stok_telur_model->recalculateStock($tgl_input);
            
            redirect(site_url('telur'));
        }
    }

    // Controller Laporan
    public function laporan()
    {
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ // Cek apakah user telah memilih filter dan klik tombol tampilkan
            $filter = $_GET['filter']; // Ambil data filder yang dipilih user

            if($filter == '1'){ // Jika filter nya 1 (per tanggal)
                $tgl = $_GET['tanggal'];
                
                $ket = 'Data Transaksi Tanggal '.date('d-m-y', strtotime($tgl));
                $url_cetak = 'cetak?filter=1&tanggal='.$tgl;
                $transaksi = $this->Telur_model->view_by_date($tgl); // Panggil fungsi view_by_date yang ada di Telur_model
                $data['total_harian'] = $this->Telur_model->getTotalTelurByDate($tgl);
            }else if($filter == '2'){ // Jika filter nya 2 (per bulan)
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                
                $ket = 'Data Transaksi Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $url_cetak = 'cetak?filter=2&bulan='.$bulan.'&tahun='.$tahun;
                $transaksi = $this->Telur_model->view_by_month($bulan, $tahun); // Panggil fungsi view_by_month yang ada di Telur_model
            }else if($filter == '3'){ // Jika filter nya 3 (per tahun)
                $tahun = $_GET['tahun'];
                
                $ket = 'Data Transaksi Tahun '.$tahun;
                $url_cetak = 'cetak?filter=3&tahun='.$tahun;
                $transaksi = $this->Telur_model->view_by_year($tahun); // Panggil fungsi view_by_year yang ada di Telur_model
            }else{
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                
                $ket = 'Data Transaksi Per '.$awal.' Sampai '.$akhir;
                $url_cetak = 'cetak?filter=4&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir;
                $transaksi = $this->Telur_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ // Jika user tidak mengklik tombol tampilkan
            $ket = 'Semua Data Transaksi';
            $url_cetak = 'cetak';
            $transaksi = $this->Telur_model->view_all(); // Panggil fungsi view_all yang ada di Telur_model
        }
        $data["title"] = "Laporan Telur Harian";
        $data['ket'] = $ket;
        $data['url_cetak'] = base_url('telur/'.$url_cetak);
        $data['telur'] = $transaksi;
        $data['option_tahun'] = $this->Telur_model->option_tahun();
       if (!isset($data['total_harian'])) {
            $data['total_harian'] = null; // atau 0
        }
        // --- AKHIR TAMBAHAN ---

        $this->load->view('telur/laporan', $data);
    }

    public function cetak(){
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ // Cek apakah user telah memilih filter dan klik tombol tampilkan
            $filter = $_GET['filter']; // Ambil data filder yang dipilih user

            if($filter == '1'){ // Jika filter nya 1 (per tanggal)
                $tgl = $_GET['tanggal'];
                
                $ket = 'Data Transaksi Tanggal '.date('d-m-Y', strtotime($tgl));
                $transaksi = $this->Telur_model->view_by_date($tgl); // Panggil fungsi view_by_date yang ada di Telur_model
            }else if($filter == '2'){ // Jika filter nya 2 (per bulan)
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                
                $ket = 'Data Transaksi Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $transaksi = $this->Telur_model->view_by_month($bulan, $tahun); // Panggil fungsi view_by_month yang ada di Telur_model
            }else if($filter == '3'){ // Jika filter nya 3 (per tahun)
                $tahun = $_GET['tahun'];
                
                $ket = 'Data Transaksi Tahun '.$tahun;
                $transaksi = $this->Telur_model->view_by_year($tahun); // Panggil fungsi view_by_year yang ada di Telur_model
            }else{
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                
                $ket = 'Data Transaksi Per '.$awal.' Sampai '.$akhir;
                $transaksi = $this->Telur_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ // Jika user tidak mengklik tombol tampilkan
            $ket = 'Semua Data Transaksi';
            $transaksi = $this->Telur_model->view_all(); // Panggil fungsi view_all yang ada di Telur_model
        }
        
        $data['ket'] = $ket;
        $data['telur'] = $transaksi;
        
    ob_start();
    $this->load->view('telur/print', $data);
    $html = ob_get_contents();
        ob_end_clean();
        
    require_once('./assets/html2pdf/html2pdf.class.php');
    $pdf = new HTML2PDF('L','A4','en');
    $pdf->pdf->SetDisplayMode('real');
    $pdf->WriteHTML($html);
    $pdf->Output('Laporan Telur Harian.pdf', 'F');
    header("Content-type:application/pdf");
    echo file_get_contents('Laporan Telur Harian.pdf');
  }
  // ... (kode fungsi cetak() Anda berakhir di sini) ...

    // --- TAMBAHKAN FUNGSI BARU DI BAWAH INI ---
    public function get_data_kandang_ajax()
    {
        $id_kandang = $this->input->post('id_kandang');
        $tanggal = $this->input->post('tanggal');

        // Load model yang kita butuhkan
        $this->load->model('Ayam_masuk_model');
        $this->load->model('Ayam_mati_model');

        // 1. Ambil data flock (ayam masuk) terbaru
        $flock = $this->Ayam_masuk_model->getLatestFlockByKandang($id_kandang); 

        $response = [
            'tanggal_ci' => '',
            'umur_sekarang' => 0,
            'jumlah_mati' => 0,
            'populasi_akhir' => 0
        ];

        if ($flock) {
            // 2. Ambil data mati HARI INI
            $mati_hari_ini = $this->Ayam_mati_model->getMatiByDate($id_kandang, $tanggal);

            // 3. Ambil total mati SEBELUM hari ini (kumulatif)
            $mati_kumulatif = $this->Ayam_mati_model->getTotalMatiBeforeDate($id_kandang, $tanggal, $flock->tgl_masuk);

            // --- Mulai Perhitungan ---
            
            // Tanggal CI dari tbl_ayam_masuk
            $response['tanggal_ci'] = $flock->tgl_masuk;

            // Hitung Umur Saat Ini
            $tgl_masuk = new DateTime($flock->tgl_masuk);
            $tgl_transaksi = new DateTime($tanggal);
            $selisih_hari = $tgl_transaksi->diff($tgl_masuk)->days;
            $response['umur_sekarang'] = $flock->umur + $selisih_hari; // 'umur' awal + selisih hari

            // Jumlah Mati (hari ini)
            $response['jumlah_mati'] = (int) ($mati_hari_ini->total_mati ?? 0);

            // Hitung Populasi Akhir (Sisa)
           // Hitung Populasi Akhir (Sisa)
            $populasi_awal = $flock->jumlah; // 'jumlah' dari tbl_ayam_masuk
            $total_mati_sebelumnya = (int) ($mati_kumulatif->total_mati_kumulatif ?? 0);
            $jumlah_mati_hari_ini = (int) ($mati_hari_ini->total_mati ?? 0); // <-- Ambil data mati hari ini

            // PERBAIKAN: Kurangi juga dengan kematian hari ini
            $response['populasi_akhir'] = $populasi_awal - $total_mati_sebelumnya - $jumlah_mati_hari_ini;
            }

        // Kirim data kembali sebagai JSON
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    public function get_total_telur_harian_ajax()
    {
        $tanggal = $this->input->post('tanggal');

        // Panggil fungsi model yang baru kita buat
        // (Asumsi Telur_model sudah di-load di __construct)
        $total_telur = $this->Telur_model->getTotalTelurByDate($tanggal);

        // Kirim kembali sebagai JSON
        header('Content-Type: application/json');
        echo json_encode(['total_telur_hari_ini' => $total_telur]);
    }
    
} // <-- Ini adalah penutup class Telur
