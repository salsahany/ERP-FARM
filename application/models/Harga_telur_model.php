<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Harga_telur_model extends CI_Model {

    /**
     * Get all data with limit
     * OPTIMIZED: Added limit and specific column selection
     */
    public function getAll($limit = 50)
    {
        // Select specific columns (avoid SELECT *)
        $this->db->select('Tanggal_Berlaku, Jenis_Telur, Satuan_Jual, Harga_Satuan_Butir');
        $this->db->order_by('Tanggal_Berlaku', 'DESC');
        $this->db->order_by('Jenis_Telur', 'ASC');
        $this->db->limit($limit);
        return $this->db->get('tbl_harga_telur')->result();
    }

    public function add($data)
    {
        return $this->db->insert('tbl_harga_telur', $data);
    }
    
    public function getById($tanggal, $jenis)
    {
        $this->db->where('DATE(Tanggal_Berlaku)', $tanggal);
        $this->db->where('Jenis_Telur', $jenis);
        return $this->db->get('tbl_harga_telur')->row();
    }
    
    public function update($tanggal, $jenis, $data)
    {
        $this->db->where('Tanggal_Berlaku', $tanggal);
        $this->db->where('Jenis_Telur', $jenis);
        return $this->db->update('tbl_harga_telur', $data);
    }
    
    public function delete($tanggal, $jenis)
    {
        $this->db->where('Tanggal_Berlaku', $tanggal);
        $this->db->where('Jenis_Telur', $jenis);
        return $this->db->delete('tbl_harga_telur');
    }
    
    public function getLatestPriceByJenis($jenis) {
        $this->db->where('Jenis_Telur', $jenis);
        $this->db->order_by('Tanggal_Berlaku', 'DESC');
        $this->db->limit(1);
        return $this->db->get('tbl_harga_telur')->row();
    }
    
    public function getPriceByDate($tanggal) {
        $this->db->where('Tanggal_Berlaku', $tanggal);
        return $this->db->get('tbl_harga_telur')->result();
    }
}
