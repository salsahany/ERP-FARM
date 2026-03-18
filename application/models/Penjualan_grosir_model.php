<?php defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan_grosir_model extends CI_Model
{
    private $_table = "tbl_penjualan_grosir";

    /**
     * Get all data with pagination support
     * OPTIMIZED: Added limit and specific column selection
     */
    public function getAll($limit = 50, $offset = 0)
    {
        // Select specific columns (avoid SELECT *)
        $this->db->select('id_grosir, tgl_penjualan, nama_pembeli, jenis_telur, jumlah_ikat, harga_per_butir, total_harga');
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
        $this->db->trans_start(); 

        // 1. Masukkan Data Penjualan
        $this->db->insert($this->_table, $data);

        // 2. Kurangi Stok Telur
        // Asumsi: 1 Ikat = 300 Butir
        $jml_butir = $data['jumlah_ikat'] * 300;
        
        // Estimasi berat: 300 butir * 62.5g = 18.75 kg (approx)
        $est_berat_kg = $data['jumlah_ikat'] * 18.75; 

        // Update tbl_telur - Mengurangi stok (jumlah dan estimasi berat)
        $this->db->set('jumlah', 'jumlah - ' . (int)$jml_butir, FALSE);
        $this->db->set('berat', 'berat - ' . $est_berat_kg, FALSE);
        $this->db->update('tbl_telur');

        $this->db->trans_complete();
        return $this->db->trans_status();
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
        // $this->db->limit(100); // Optional limit for all data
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