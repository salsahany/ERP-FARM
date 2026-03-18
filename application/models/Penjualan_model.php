<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan_model extends CI_Model {

    public function getAllPenjualan()
    {
        return $this->db->get('tbl_penjualan')->result();
    }

    public function addPenjualan($data)
    {
        // Start transaction
        $this->db->trans_start();

        // Insert sales data
        $this->db->insert('tbl_penjualan', $data);

        // Update stock (tbl_telur)
        // Assuming tbl_telur has a single row for stock, we need to subtract the weight
        // First, get current stock
        $current_stock = $this->db->get('tbl_telur')->row();
        if ($current_stock) {
            $new_weight = $current_stock->berat - $data['jumlah_kg'];
            // Ensure stock doesn't go negative
            if ($new_weight < 0) $new_weight = 0;
            
            $this->db->update('tbl_telur', ['berat' => $new_weight]);
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
    
    public function getSalesTrend() {
        // Group by date and type for graph
        $this->db->select('tgl_penjualan, jenis_penjualan, SUM(total_harga) as total');
        $this->db->group_by(['tgl_penjualan', 'jenis_penjualan']);
        $this->db->order_by('tgl_penjualan', 'ASC');
        return $this->db->get('tbl_penjualan')->result();
    }
}
