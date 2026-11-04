<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan_grosir extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Penjualan_grosir_model");
        $this->load->library('form_validation');
        $this->load->helper('nocache');
    }

    public function index()
    {
        // Set no-cache headers
        set_no_cache_headers();
        
        $data["title"] = "Data Penjualan Grosir";
        $data["penjualan"] = $this->Penjualan_grosir_model->getAll();
        $this->load->view('penjualan_grosir/list', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('tgl_penjualan', 'Tanggal Penjualan', 'required');
        $this->form_validation->set_rules('nama_pembeli', 'Nama Pembeli', 'required');
        $this->form_validation->set_rules('jenis_telur', 'Jenis Telur', 'required');
        $this->form_validation->set_rules('jumlah_butir', 'Jumlah (Butir)', 'required|numeric');
        $this->form_validation->set_rules('harga_per_butir', 'Harga per Butir', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data["title"] = "Tambah Penjualan Grosir";
            $this->load->view('penjualan_grosir/add', $data);
        } else {
            $jumlah_butir = $this->input->post('jumlah_butir');
            $harga_per_butir = $this->input->post('harga_per_butir');
            
            // Calculate Total: Butir * Harga
            $total_harga = $jumlah_butir * $harga_per_butir;
            
            // Tangkap Jumlah Dibayar (DP), default 0 jika kosong
            $jumlah_dibayar = (int)$this->input->post('jumlah_dibayar');
            
            // Validasi DP tidak boleh lebih dari total
            if ($jumlah_dibayar > $total_harga) {
                $jumlah_dibayar = $total_harga;
            }
            
            $sisa_tagihan = $total_harga - $jumlah_dibayar;
            $status_pembayaran = ($sisa_tagihan <= 0) ? 'Lunas' : 'Hutang';

            $data = [
                'tgl_penjualan' => $this->input->post('tgl_penjualan'),
                'nama_pembeli' => $this->input->post('nama_pembeli'),
                'jenis_telur' => $this->input->post('jenis_telur'),
                'jumlah_butir' => $jumlah_butir,
                'harga_per_butir' => $harga_per_butir,
                'total_harga' => $total_harga,
                'jumlah_dibayar' => $jumlah_dibayar,
                'sisa_tagihan' => $sisa_tagihan,
                'status_pembayaran' => $status_pembayaran
            ];

            $result = $this->Penjualan_grosir_model->add($data);

            if ($result['status'] === true) {
                // Trigger Stock Recalculation
                $this->load->model('Stok_telur_model');
                $this->Stok_telur_model->recalculateStock($this->input->post('tgl_penjualan'));

                $this->session->unset_userdata('error');
                $this->session->set_flashdata('success', $result['msg']);
                redirect('penjualan_grosir');
            } else {
                $this->session->set_flashdata('error', $result['msg']);
                redirect('penjualan_grosir/add');
            }
        }
    }

    public function bayar_cicilan()
    {
        $id_grosir = $this->input->post('id_grosir');
        $nominal_bayar = (int)$this->input->post('nominal_bayar');
        $tgl_pembayaran = $this->input->post('tgl_pembayaran');
        $keterangan = $this->input->post('keterangan');

        if (!$id_grosir || $nominal_bayar <= 0 || empty($tgl_pembayaran)) {
            $this->session->set_flashdata('error', 'Data pembayaran tidak lengkap atau nominal tidak valid.');
            redirect('penjualan_grosir');
            return;
        }

        $result = $this->Penjualan_grosir_model->bayarCicilan($id_grosir, $nominal_bayar, $tgl_pembayaran, $keterangan);

        if ($result['status']) {
            $this->session->set_flashdata('success', $result['msg']);
        } else {
            $this->session->set_flashdata('error', $result['msg']);
        }
        
        redirect('penjualan_grosir');
    }

    public function get_riwayat_cicilan_ajax($id_grosir)
    {
        $riwayat = $this->Penjualan_grosir_model->getRiwayatCicilan($id_grosir);
        header('Content-Type: application/json');
        echo json_encode($riwayat);
    }

    public function get_harga_ajax()
    {
        $tanggal = $this->input->get('tanggal');
        $jenis = $this->input->get('jenis');

        $this->load->model('Harga_telur_model');
        
        // Try to get exact match first
        $harga_data = $this->Harga_telur_model->getById($tanggal, $jenis);
        
        // If not found, try to get the latest available price (Fallback)
        if (!$harga_data) {
             $harga_data = $this->Harga_telur_model->getLatestPriceByJenis($jenis);
        }

        $response = ['harga' => 0];
        if ($harga_data) {
            $response['harga'] = $harga_data->Harga_Satuan_Butir;
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    // --- REPORT CONTROL ---
    public function laporan()
    {
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ 
            $filter = $_GET['filter']; 

            if($filter == '1'){ // Per Tanggal
                $tgl = $_GET['tanggal'];
                $ket = 'Data Penjualan Grosir Tanggal '.date('d-m-Y', strtotime($tgl));
                $url_cetak = 'cetak?filter=1&tanggal='.$tgl;
                $transaksi = $this->Penjualan_grosir_model->view_by_date($tgl); 
            }else if($filter == '2'){ // Per Bulan
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                
                $ket = 'Data Penjualan Grosir Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $url_cetak = 'cetak?filter=2&bulan='.$bulan.'&tahun='.$tahun;
                $transaksi = $this->Penjualan_grosir_model->view_by_month($bulan, $tahun); 
            }else if($filter == '3'){ // Per Tahun
                $tahun = $_GET['tahun'];
                
                $ket = 'Data Penjualan Grosir Tahun '.$tahun;
                $url_cetak = 'cetak?filter=3&tahun='.$tahun;
                $transaksi = $this->Penjualan_grosir_model->view_by_year($tahun); 
            }else{ // Interval
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                
                $ket = 'Data Penjualan Grosir Per '.$awal.' Sampai '.$akhir;
                $url_cetak = 'cetak?filter=4&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir;
                $transaksi = $this->Penjualan_grosir_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ 
            $ket = 'Semua Data Penjualan Grosir';
            $url_cetak = 'cetak';
            $transaksi = $this->Penjualan_grosir_model->view_all(); 
        }
        $data["title"] = "Laporan Penjualan Grosir";
        $data['ket'] = $ket;
        $data['url_cetak'] = base_url('penjualan_grosir/'.$url_cetak);
        $data['penjualan'] = $transaksi;
        $data['option_tahun'] = $this->Penjualan_grosir_model->option_tahun();
        
        $this->load->view('penjualan_grosir/laporan', $data);
    } 

    public function cetak(){
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ 
            $filter = $_GET['filter']; 

            if($filter == '1'){ 
                $tgl = $_GET['tanggal'];
                $ket = 'Data Penjualan Grosir Tanggal '.date('d-m-Y', strtotime($tgl));
                $transaksi = $this->Penjualan_grosir_model->view_by_date($tgl); 
            }else if($filter == '2'){ 
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                $ket = 'Data Penjualan Grosir Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $transaksi = $this->Penjualan_grosir_model->view_by_month($bulan, $tahun); 
            }else if($filter == '3'){ 
                $tahun = $_GET['tahun'];
                $ket = 'Data Penjualan Grosir Tahun '.$tahun;
                $transaksi = $this->Penjualan_grosir_model->view_by_year($tahun); 
            }else{ 
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                $ket = 'Data Penjualan Grosir Per '.$awal.' Sampai '.$akhir;
                $transaksi = $this->Penjualan_grosir_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ 
            $ket = 'Semua Data Penjualan Grosir';
            $transaksi = $this->Penjualan_grosir_model->view_all(); 
        }
        
        $data['ket'] = $ket;
        $data['penjualan'] = $transaksi;
        
        ob_start();
        $this->load->view('penjualan_grosir/print', $data);
        $html = ob_get_contents();
        ob_end_clean();
            
        require_once('./assets/html2pdf/html2pdf.class.php');
        $pdf = new HTML2PDF('L','A4','en');
        $pdf->pdf->SetDisplayMode('real');
        $pdf->WriteHTML($html);
        $pdf->Output('Laporan Penjualan Grosir.pdf', 'F');
        header("Content-type:application/pdf");
        echo file_get_contents('Laporan Penjualan Grosir.pdf');
    }
}
