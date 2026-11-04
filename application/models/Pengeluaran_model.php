<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model {

    public function getAllPengeluaran($limit = 1000, $offset = 0)
    {
        $this->db->select('tbl_pengeluaran_operasional.*, tbl_supplier.nama as nama_supplier');
        $this->db->from('tbl_pengeluaran_operasional');
        $this->db->join('tbl_supplier', 'tbl_pengeluaran_operasional.id_supplier = tbl_supplier.id_supplier', 'left');
        $this->db->order_by('tgl_pengeluaran', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function addPengeluaran($data)
    {
        return $this->db->insert('tbl_pengeluaran_operasional', $data);
    }
    
    public function getExpenseComposition() {
        $this->db->select('kategori, SUM(nominal) as total');
        $this->db->group_by('kategori');
        return $this->db->get('tbl_pengeluaran_operasional')->result();
    }
    
    public function getTotalPengeluaran() {
        $this->db->select_sum('nominal');
        $query = $this->db->get('tbl_pengeluaran_operasional');
        return $query->row()->nominal;
    }
}
