<?php defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan_eceran_model extends CI_Model
{
    private $_table = "tbl_penjualan_eceran";

    /**
     * Get all data with pagination support
     * OPTIMIZED: Added limit and specific column selection
     */
    public function getAll($limit = 1000, $offset = 0)
    {
        // Select specific columns
        $this->db->select('id_eceran, tgl_penjualan, total_rp, total_retak_rp, total_tm_rp, total_ks_rp, pcs_normal, pcs_tm, pcs_ks, pcs_retak, total_pcs');
        $this->db->order_by('tgl_penjualan', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->_table)->result();
    }

    /**
     * Count total records for pagination
     */
    public function countAll()
    {
        return $this->db->count_all($this->_table);
    }

    public function add($data)
    {
        // Start Transaction
        $this->db->trans_start();

        // 2. Calculate & Reduce Stock
        // Get Prices
        $this->load->model('Harga_telur_model');
        // Assuming current price applies. If historical accuracy is needed, we'd query by date.
        // But retail sales usually happen "now".
        $harga_te = $this->Harga_telur_model->getLatestPriceByJenis('TE'); // Telur Eceran
        $harga_tr = $this->Harga_telur_model->getLatestPriceByJenis('TR'); // Telur Retak

        $qty_normal = 0;
        $qty_retak = 0;

        // Calculate quantity for Normal Eggs (TE)
        if ($harga_te && $harga_te->Harga_Satuan_Butir > 0 && isset($data['total_rp']) && $data['total_rp'] > 0) {
            $qty_normal = floor($data['total_rp'] / $harga_te->Harga_Satuan_Butir);
        }

        // Calculate quantity for Cracked Eggs (TR)
        if ($harga_tr && $harga_tr->Harga_Satuan_Butir > 0 && isset($data['total_retak_rp']) && $data['total_retak_rp'] > 0) {
            $qty_retak = floor($data['total_retak_rp'] / $harga_tr->Harga_Satuan_Butir);
        }

        // Calculate quantity for Medium Eggs (TM)
        $harga_tm = $this->Harga_telur_model->getLatestPriceByJenis('TM');
        $qty_tm = 0;
        if ($harga_tm && $harga_tm->Harga_Satuan_Butir > 0 && isset($data['total_tm_rp']) && $data['total_tm_rp'] > 0) {
            $qty_tm = floor($data['total_tm_rp'] / $harga_tm->Harga_Satuan_Butir);
        }

        // Calculate quantity for Small Eggs (KS)
        $harga_ks = $this->Harga_telur_model->getLatestPriceByJenis('KS');
        $qty_ks = 0;
        if ($harga_ks && $harga_ks->Harga_Satuan_Butir > 0 && isset($data['total_ks_rp']) && $data['total_ks_rp'] > 0) {
            $qty_ks = floor($data['total_ks_rp'] / $harga_ks->Harga_Satuan_Butir);
        }

        $total_qty_to_reduce = $qty_normal + $qty_retak + $qty_tm + $qty_ks;
        
        // Populate data with pcs
        $data['pcs_normal'] = $qty_normal;
        $data['pcs_retak'] = $qty_retak;
        $data['pcs_tm'] = $qty_tm;
        $data['pcs_ks'] = $qty_ks;
        $data['total_pcs'] = $total_qty_to_reduce;

        // 1. Insert Sales Data
        $this->db->insert($this->_table, $data);

        if ($total_qty_to_reduce > 0) {
             // 0. Cek Stok Terlebih Dahulu
             $stok_db = $this->db->get('tbl_telur')->row();
             if (!$stok_db || $stok_db->jumlah < $total_qty_to_reduce) {
                 $this->db->trans_rollback();
                 return ['status' => false, 'msg' => 'Stok telur tidak mencukupi! Estimasi penjualan eceran butuh ' . $total_qty_to_reduce . ' butir, sisa stok: ' . ($stok_db ? $stok_db->jumlah : 0) . ' butir.'];
             }

             // Reduce Stock in tbl_telur
             $est_weight_kg = $total_qty_to_reduce / 16; 
             
             $this->db->set('jumlah', 'jumlah - ' . (int)$total_qty_to_reduce, FALSE);
             $this->db->set('berat', 'berat - ' . $est_weight_kg, FALSE);
             $this->db->update('tbl_telur');
        }

        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            return ['status' => false, 'msg' => 'Terjadi kesalahan sistem saat menyimpan data.'];
        }
        return ['status' => true, 'msg' => 'Berhasil disimpan'];
    }

    // --- REPORTING METHODS ---

    public function view_by_date($date){
        $this->db->where('DATE(tgl_penjualan)', date('Y-m-d', strtotime($date)));
        return $this->db->get($this->_table)->result();
    }
        
    public function view_by_month($month, $year){
        $this->db->where('MONTH(tgl_penjualan)', $month);
        $this->db->where('YEAR(tgl_penjualan)', $year);
        return $this->db->get($this->_table)->result();
    }
        
    public function view_by_year($year){
        $this->db->where('YEAR(tgl_penjualan)', $year);
        return $this->db->get($this->_table)->result();
    }
        
    public function view_by_interval($tgl_awal, $tgl_akhir){
        $this->db->where("DATE(tgl_penjualan) BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        return $this->db->get($this->_table)->result();
    }

    public function view_all(){
        $this->db->order_by('tgl_penjualan', 'DESC');
        // $this->db->limit(100); 
        return $this->db->get($this->_table)->result();
    }
        
    public function option_tahun(){
        $this->db->select('YEAR(tgl_penjualan) AS tahun'); 
        $this->db->from($this->_table);
        $this->db->order_by('YEAR(tgl_penjualan)');
        $this->db->group_by('YEAR(tgl_penjualan)');
        return $this->db->get()->result();
    }
}
