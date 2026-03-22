<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Test_sync extends CI_Controller {
    public function index() {
        $this->load->model('Stok_telur_model');
        $date = '2026-03-23'; // Today's date from metadata! Wait, let's just use date('Y-m-d') 
        $date = date('Y-m-d');

        // Let's use the DB directly to test Eceran
        $this->db->select('SUM(total_rp) as total_tb, SUM(total_tm_rp) as total_tm, SUM(total_ks_rp) as total_ks, SUM(total_retak_rp) as total_tr');
        $this->db->where('DATE(tgl_penjualan)', $date);
        $eceran = $this->db->get('tbl_penjualan_eceran')->row();
        
        $prices = ['TB' => 0, 'TM' => 0, 'KS' => 0, 'TR' => 0];
        $this->load->model('Harga_telur_model');
        foreach (['TB', 'TM', 'KS', 'TR'] as $type) {
             $search_type = ($type == 'TB') ? 'TE' : $type;
             $latest = $this->Harga_telur_model->getLatestPriceByJenis($search_type);
             if ($latest) $prices[$type] = $latest->Harga_Satuan_Butir;
        }
        
        echo "=== DEBUG INFO ===\n";
        echo "Date: $date\n";
        echo "Prices:\n";
        print_r($prices);
        echo "Eceran Sales:\n";
        var_dump($eceran);
        
        echo "\nRunning syncDailyStock...\n";
        $this->Stok_telur_model->syncDailyStock($date);
        
        $this->db->where('tanggal', $date);
        $logs = $this->db->get('tbl_log_stok_telur')->result();
        echo "Logs created in tbl_log_stok_telur:\n";
        print_r($logs);
        echo "\nDone\n";
    }
}
