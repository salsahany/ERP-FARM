<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Penjualan Grosir - OPTIMIZED VERSION
 * 
 * Improvements:
 * 1. Added limit and offset for pagination
 * 2. Select specific columns instead of SELECT *
 * 3. Added countAll() for pagination
 * 4. Added getByDateRange() for filtering
 * 5. Added getTotalSales() for dashboard summary
 */

class Penjualan_grosir_model extends CI_Model
{
    private $_table = "tbl_penjualan_grosir";

    /**
     * Get all data with pagination support
     * 
     * @param int $limit Number of records to fetch
     * @param int $offset Starting position
     * @return array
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
     * 
     * @return int
     */
    public function countAll()
    {
        return $this->db->count_all($this->_table);
    }

    /**
     * Get data by date range with limit
     * Useful for reports and filtering
     * 
     * @param string $start_date Start date (Y-m-d)
     * @param string $end_date End date (Y-m-d)
     * @param int $limit Maximum records to return
     * @return array
     */
    public function getByDateRange($start_date, $end_date, $limit = 100)
    {
        $this->db->select('*');
        $this->db->where('tgl_penjualan >=', $start_date);
        $this->db->where('tgl_penjualan <=', $end_date);
        $this->db->order_by('tgl_penjualan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->_table)->result();
    }

    /**
     * Get recent sales (last N days)
     * Optimized for dashboard display
     * 
     * @param int $days Number of days to look back
     * @param int $limit Maximum records
     * @return array
     */
    public function getRecentSales($days = 7, $limit = 20)
    {
        $this->db->select('id_grosir, tgl_penjualan, nama_pembeli, jenis_telur, total_harga');
        $this->db->where('tgl_penjualan >=', "DATE_SUB(CURDATE(), INTERVAL {$days} DAY)", FALSE);
        $this->db->order_by('tgl_penjualan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->_table)->result();
    }

    /**
     * Get total sales amount (for dashboard KPI)
     * Optionally filtered by date range
     * 
     * @param string|null $start_date Start date (optional)
     * @param string|null $end_date End date (optional)
     * @return float
     */
    public function getTotalSales($start_date = null, $end_date = null)
    {
        $this->db->select_sum('total_harga');
        
        if ($start_date) {
            $this->db->where('tgl_penjualan >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('tgl_penjualan <=', $end_date);
        }
        
        $query = $this->db->get($this->_table);
        $result = $query->row();
        
        return $result->total_harga ? (float)$result->total_harga : 0;
    }

    /**
     * Get sales by egg type (for analytics)
     * 
     * @param int $limit
     * @return array
     */
    public function getSalesByEggType($limit = 10)
    {
        $this->db->select('jenis_telur, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan');
        $this->db->group_by('jenis_telur');
        $this->db->order_by('total_penjualan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->_table)->result();
    }

    /**
     * Add new sale record
     * 
     * @param array $data Sale data
     * @return bool
     */
    public function add($data)
    {
        // Simple insert without stock management
        // Stock management should be handled separately if needed
        return $this->db->insert($this->_table, $data);
    }

    /**
     * Get sale by ID
     * 
     * @param int $id
     * @return object|null
     */
    public function getById($id)
    {
        $this->db->where('id_grosir', $id);
        return $this->db->get($this->_table)->row();
    }

    /**
     * Update sale record
     * 
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $this->db->where('id_grosir', $id);
        return $this->db->update($this->_table, $data);
    }

    /**
     * Delete sale record
     * 
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->db->where('id_grosir', $id);
        return $this->db->delete($this->_table);
    }

    /**
     * Search sales by buyer name or egg type
     * 
     * @param string $keyword Search keyword
     * @param int $limit
     * @return array
     */
    public function search($keyword, $limit = 50)
    {
        $this->db->select('*');
        $this->db->group_start();
        $this->db->like('nama_pembeli', $keyword);
        $this->db->or_like('jenis_telur', $keyword);
        $this->db->group_end();
        $this->db->order_by('tgl_penjualan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->_table)->result();
    }
}
