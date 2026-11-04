<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Overview extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model("Overview_model");
		$this->load->helper('nocache');
	}



	public function index()

	{
		// Set no-cache headers
		set_no_cache_headers();
		
		$data["title"] = "Dashboard";
		$data["stok_pakan"] = $this->Overview_model->getStokPakan();
		$data["stok_vitamin"] = $this->Overview_model->getStokVitamin();
		$data["jml_supplier"] = $this->Overview_model->getJmlSupplier();
		$data["jml_pegawai"] = $this->Overview_model->getJmlPegawai();
		$data["total_ayam"] = $this->Overview_model->getTotalAyam();
		$data["total_kandang"] = $this->Overview_model->getTotalKandang();
		$data["jml_telur_harian"] = $this->Overview_model->getTelurHarian();
		$data["data_ayam"] = $this->Overview_model->getAyam();
		$data["data_telur"] = $this->Overview_model->getTelur();
		
		// Grafik Jumlah (Kg) Telur Harian - dengan validasi
		$chartJml = $this->Overview_model->getTelurHarian()->result();
		$data['jml_telur_harian'] = json_encode(!empty($chartJml) ? $chartJml : []);
		
		// Grafik Kalkulasi Telur Harian - dengan validasi
		$chartKalkulasi = $this->Overview_model->getKalkulasi_TelurHarian()->result();
		$data['kalkulasi_telur_harian'] = json_encode(!empty($chartKalkulasi) ? $chartKalkulasi : []);
		
		// Grafik Ayam Mati - dengan validasi
		$chartAyamMati = $this->Overview_model->getAyamMati()->result();
		$data['jml_ayam_mati'] = json_encode(!empty($chartAyamMati) ? $chartAyamMati : []);
		
		// Grafik Ayam Masuk - dengan validasi
		$chartAyamMasuk = $this->Overview_model->getAyamMasuk()->result();
		$data['jml_ayam_masuk'] = json_encode(!empty($chartAyamMasuk) ? $chartAyamMasuk : []);
		
		// Grafik Pakan Masuk - dengan validasi
		$chartPakanMasuk = $this->Overview_model->getPakanMasuk()->result();
		$data['jml_pakan_masuk'] = json_encode(!empty($chartPakanMasuk) ? $chartPakanMasuk : []);
		
		// Grafik Pakan Harian - dengan validasi
		$chartPakanHarian = $this->Overview_model->getPakanHarian()->result();
		$data['jml_pakan_harian'] = json_encode(!empty($chartPakanHarian) ? $chartPakanHarian : []);

        // NEW DATA FOR DASHBOARD - dengan validasi
        $trendHargaTelur = $this->Overview_model->getHargaTelurTrend()->result();
        $data['trend_harga_telur'] = json_encode(!empty($trendHargaTelur) ? $trendHargaTelur : []);
        
        $trendPenjualan = $this->Overview_model->getPenjualanTrend()->result();
        $data['trend_penjualan'] = json_encode(!empty($trendPenjualan) ? $trendPenjualan : []);
        
        $trendPengeluaran = $this->Overview_model->getPengeluaranTrend()->result();
        $data['trend_pengeluaran'] = json_encode(!empty($trendPengeluaran) ? $trendPengeluaran : []);
        
        $komposisiPengeluaran = $this->Overview_model->getPengeluaranComposition()->result();
        $data['komposisi_pengeluaran'] = json_encode(!empty($komposisiPengeluaran) ? $komposisiPengeluaran : []);

        // KPI
        $data['avg_kpi'] = $this->Overview_model->getAverageKPI();

		$this->load->view('overview', $data);
	}
}
