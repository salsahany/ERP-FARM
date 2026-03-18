<?php defined('BASEPATH') or exit('No direct script access allowed');

class Gaji_model extends CI_Model
{
    private $_table_pegawai = "tbl_pegawai";
    private $_table_kasbon = "tbl_kasbon";
    private $_table_history = "tbl_gaji_history";

    public function getAllPegawaiWithKasbon()
    {
        // Get all employees and their current unpaid 'kasbon' total
        // Using a subquery to get the sum of unpaid kasbon
        $this->db->select("p.*, (SELECT COALESCE(SUM(k.jumlah_kasbon), 0) FROM {$this->_table_kasbon} k WHERE k.id_pegawai = p.id_pegawai AND k.status_potong = 'belum') as total_kasbon");
        $this->db->from($this->_table_pegawai . ' p');
        return $this->db->get()->result();
        
        // Alternative query if above is tricky in CI query builder:
        // $query = $this->db->query("SELECT p.*, (SELECT COALESCE(SUM(jumlah_kasbon), 0) FROM tbl_kasbon WHERE id_pegawai = p.id_pegawai AND status_potong = 'belum') as total_kasbon FROM tbl_pegawai p");
        // return $query->result();
    }
    
    public function getPegawaiById($id_pegawai)
    {
        return $this->db->get_where($this->_table_pegawai, ["id_pegawai" => $id_pegawai])->row();
    }

    public function getTotalKasbonBelumLunas($id_pegawai)
    {
        $this->db->select_sum('jumlah_kasbon');
        $this->db->where('id_pegawai', $id_pegawai);
        $this->db->where('status_potong', 'belum');
        $result = $this->db->get($this->_table_kasbon)->row();
        return $result->jumlah_kasbon ? $result->jumlah_kasbon : 0;
    }

    public function bayarGaji($id_pegawai, $data_history)
    {
        $this->db->trans_start();

        // 1. Insert into history
        $this->db->insert($this->_table_history, $data_history);

        // 2. Update status_potong in tbl_kasbon
        // Only update records that were 'belum' (unpaid) at the time of calculation
        // To be safe, we could mark them by date, but simple status update is requested.
        $this->db->where('id_pegawai', $id_pegawai);
        $this->db->where('status_potong', 'belum');
        $this->db->update($this->_table_kasbon, ['status_potong' => 'sudah']);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function checkStatusGaji($id_pegawai, $start_date, $end_date)
    {
        $this->db->where('id_pegawai', $id_pegawai);
        // Using date part only for comparison if needed, but DATETIME is stored.
        // Assuming user passes full datetime string or date string 'Y-m-d 00:00:00' and 'Y-m-d 23:59:59'
        // Or simpler: DATE(tanggal_bayar)
        $this->db->where('tanggal_bayar >=', $start_date);
        $this->db->where('tanggal_bayar <=', $end_date);
        return $this->db->get($this->_table_history)->row();
    }

    public function getLaporan($start_date, $end_date)
    {
        $this->db->select('h.*, p.nama, p.jabatan');
        $this->db->from($this->_table_history . ' h');
        $this->db->join($this->_table_pegawai . ' p', 'p.id_pegawai = h.id_pegawai');
        
        if($start_date && $end_date){
             $this->db->where('h.tanggal_bayar >=', $start_date);
             $this->db->where('h.tanggal_bayar <=', $end_date);
        }
        
        $this->db->order_by('h.tanggal_bayar', 'DESC');
        return $this->db->get()->result();
    }
}
