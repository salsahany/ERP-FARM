<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan_eceran extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Penjualan_eceran_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data["title"] = "Data Penjualan Eceran";
        $data["penjualan"] = $this->Penjualan_eceran_model->getAll();
        $this->load->view('penjualan_eceran/list', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('tgl_penjualan', 'Tanggal Penjualan', 'required');
        $this->form_validation->set_rules('total_rp', 'Total Penjualan (Rp)', 'required|numeric');
        $this->form_validation->set_rules('total_retak_rp', 'Total Telur Retak (Rp)', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data["title"] = "Tambah Penjualan Eceran";
            $this->load->view('penjualan_eceran/add', $data);
        } else {
            $data = [
                'tgl_penjualan' => $this->input->post('tgl_penjualan'),
                'total_rp' => $this->input->post('total_rp'),
                'total_retak_rp' => $this->input->post('total_retak_rp')
            ];

            $result = $this->Penjualan_eceran_model->add($data);

            if ($result['status'] === true) {
                // Trigger Stock Recalculation
                $this->load->model('Stok_telur_model');
                $this->Stok_telur_model->recalculateStock($this->input->post('tgl_penjualan'));

                $this->session->unset_userdata('error');
                $this->session->set_flashdata('success', $result['msg']);
                redirect('penjualan_eceran');
            } else {
                $this->session->set_flashdata('error', $result['msg']);
                redirect('penjualan_eceran/add');
            }
        }
    }

    // --- REPORT CONTROL ---
    public function laporan()
    {
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ 
            $filter = $_GET['filter']; 

            if($filter == '1'){ // Per Tanggal
                $tgl = $_GET['tanggal'];
                $ket = 'Data Penjualan Eceran Tanggal '.date('d-m-Y', strtotime($tgl));
                $url_cetak = 'cetak?filter=1&tanggal='.$tgl;
                $transaksi = $this->Penjualan_eceran_model->view_by_date($tgl); 
            }else if($filter == '2'){ // Per Bulan
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                
                $ket = 'Data Penjualan Eceran Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $url_cetak = 'cetak?filter=2&bulan='.$bulan.'&tahun='.$tahun;
                $transaksi = $this->Penjualan_eceran_model->view_by_month($bulan, $tahun); 
            }else if($filter == '3'){ // Per Tahun
                $tahun = $_GET['tahun'];
                
                $ket = 'Data Penjualan Eceran Tahun '.$tahun;
                $url_cetak = 'cetak?filter=3&tahun='.$tahun;
                $transaksi = $this->Penjualan_eceran_model->view_by_year($tahun); 
            }else{ // Interval
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                
                $ket = 'Data Penjualan Eceran Per '.$awal.' Sampai '.$akhir;
                $url_cetak = 'cetak?filter=4&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir;
                $transaksi = $this->Penjualan_eceran_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ 
            $ket = 'Semua Data Penjualan Eceran';
            $url_cetak = 'cetak';
            $transaksi = $this->Penjualan_eceran_model->view_all(); 
        }
        $data["title"] = "Laporan Penjualan Eceran";
        $data['ket'] = $ket;
        $data['url_cetak'] = base_url('penjualan_eceran/'.$url_cetak);
        $data['penjualan'] = $transaksi;
        $data['option_tahun'] = $this->Penjualan_eceran_model->option_tahun();
        
        $this->load->view('penjualan_eceran/laporan', $data);
    } 

    public function cetak(){
        if(isset($_GET['filter']) && ! empty($_GET['filter'])){ 
            $filter = $_GET['filter']; 

            if($filter == '1'){ 
                $tgl = $_GET['tanggal'];
                $ket = 'Data Penjualan Eceran Tanggal '.date('d-m-Y', strtotime($tgl));
                $transaksi = $this->Penjualan_eceran_model->view_by_date($tgl); 
            }else if($filter == '2'){ 
                $bulan = $_GET['bulan'];
                $tahun = $_GET['tahun'];
                $nama_bulan = array('', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                $ket = 'Data Penjualan Eceran Bulan '.$nama_bulan[$bulan].' '.$tahun;
                $transaksi = $this->Penjualan_eceran_model->view_by_month($bulan, $tahun); 
            }else if($filter == '3'){ 
                $tahun = $_GET['tahun'];
                $ket = 'Data Penjualan Eceran Tahun '.$tahun;
                $transaksi = $this->Penjualan_eceran_model->view_by_year($tahun); 
            }else{ 
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $awal = date('d-m-Y', strtotime($tgl_awal));
                $akhir = date('d-m-Y', strtotime($tgl_akhir));
                $ket = 'Data Penjualan Eceran Per '.$awal.' Sampai '.$akhir;
                $transaksi = $this->Penjualan_eceran_model->view_by_interval($tgl_awal, $tgl_akhir);
            }
        }else{ 
            $ket = 'Semua Data Penjualan Eceran';
            $transaksi = $this->Penjualan_eceran_model->view_all(); 
        }
        
        $data['ket'] = $ket;
        $data['penjualan'] = $transaksi;
        
        ob_start();
        $this->load->view('penjualan_eceran/print', $data);
        $html = ob_get_contents();
        ob_end_clean();
            
        require_once('./assets/html2pdf/html2pdf.class.php');
        $pdf = new HTML2PDF('L','A4','en');
        $pdf->pdf->SetDisplayMode('real');
        $pdf->WriteHTML($html);
        $pdf->Output('Laporan Penjualan Eceran.pdf', 'F');
        header("Content-type:application/pdf");
        echo file_get_contents('Laporan Penjualan Eceran.pdf');
    }
}
