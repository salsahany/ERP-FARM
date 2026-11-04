<?php defined('BASEPATH') or exit('No direct script access allowed');

class Overview_model extends CI_Model
{
	private $_table = "tbl_pakan";

	public function getAll()
	{
		return $this->db->get($this->_table)->result();
	}

	public function getStokPakan()
	{
		$query = $this->db->query('SELECT tgl_update, SUM(stok) AS jml_stok FROM tbl_pakan');
		return $query->result();
	}

	public function getStokVitamin()
	{
		$query = $this->db->query('SELECT tgl_update, SUM(stok) AS jml_stok FROM tbl_vitamin');
		return $query->result();
	}

	public function getTotalAyam()
	{
		$query = $this->db->query('SELECT tgl_update, SUM(jml_ayam) AS jumlah FROM tbl_kandang');
		return $query->result();
	}

	public function getTelur()
	{
		$query = $this->db->query('SELECT * FROM tbl_telur');
		return $query->result();
	}

	public function getAyam()
	{
		$query = $this->db->query('SELECT * FROM tbl_ayam ORDER BY jumlah DESC LIMIT 3');
		return $query->result();
	}

	public function getTelurHarian()
	{
		// OPTIMIZED: Only fetch last 7 days for chart
		$this->db->select('tgl_input, total, kalkulasi_butir');
		$this->db->order_by('tgl_input', 'DESC');
		$this->db->limit(7);
		$result = $this->db->get('tbl_telur_harian2');
		return $result;
	}

	public function getKalkulasi_TelurHarian()
	{
		// OPTIMIZED: Only fetch last 7 days
		$this->db->select('tgl_input, telur_sehat, telur_cacat, telur_putih');
		$this->db->order_by('tgl_input', 'DESC');
		$this->db->limit(7);
		$result = $this->db->get('tbl_telur_harian2');
		return $result;
	}

    public function getAverageKPI()
    {
        // Rata-rata HDP dan FCR 7 hari terakhir
        $query = $this->db->query("
            SELECT 
                AVG(persentase) as avg_hdp,
                AVG(fcr) as avg_fcr
            FROM (
                SELECT persentase, fcr 
                FROM tbl_telur_harian2 
                ORDER BY tgl_input DESC 
                LIMIT 7
            ) as last_7_days
        ");
        return $query->row();
    }

	public function getAyamMati()
	{
		// OPTIMIZED: Last 30 days only with date filter
		$this->db->select('tgl_mati, jumlah');
		$this->db->where('tgl_mati >=', 'DATE_SUB(CURDATE(), INTERVAL 30 DAY)', FALSE);
		$this->db->order_by('tgl_mati', 'DESC');
		$this->db->limit(30);
		$result = $this->db->get('tbl_ayam_mati');
		return $result;
	}

	public function getAyamMasuk()
	{
		// OPTIMIZED: Last 30 days only with date filter
		$this->db->select('tgl_masuk, jumlah');
		$this->db->where('tgl_masuk >=', 'DATE_SUB(CURDATE(), INTERVAL 30 DAY)', FALSE);
		$this->db->order_by('tgl_masuk', 'DESC');
		$this->db->limit(30);
		$result = $this->db->get('tbl_ayam_masuk');
		return $result;
	}

	public function getPakanMasuk()
	{
		// OPTIMIZED: Last 30 days only
		$this->db->select('tgl_masuk, total_harga');
		$this->db->where('tgl_masuk >=', 'DATE_SUB(CURDATE(), INTERVAL 30 DAY)', FALSE);
		$this->db->order_by('tgl_masuk', 'DESC');
		$this->db->limit(30);
		$result = $this->db->get('tbl_pakan_masuk');
		return $result;
	}

	public function getPakanHarian()
	{
		// OPTIMIZED: Last 30 days with date filter
		$query = $this->db->query("
			SELECT tgl_input, SUM(jumlah) AS jml_harian 
			FROM tbl_pakan_harian 
			WHERE tgl_input >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
			GROUP BY tgl_input
			ORDER BY tgl_input DESC
			LIMIT 30
		");
		return $query;
	}

	public function getTotalKandang()
	{
		$query = $this->db->query('SELECT count(id_kandang) AS jumlah, SUM(kapasitas) AS kapasitas FROM tbl_kandang');
		return $query->result();
	}

	public function getJmlSupplier()
	{
		$query = $this->db->count_all('tbl_supplier');
		return $query;
	}

	public function getJmlPegawai()
	{
		$query = $this->db->count_all('tbl_pegawai');
		return $query;
	}

	public function getById($id)
	{
		return $this->db->get_where($this->_table, ["id_kandang" => $id])->row();
	}

    // NEW METHODS FOR DASHBOARD

    public function getHargaTelurTrend()
    {
        // OPTIMIZED: Added date filter for better performance
        $query = $this->db->query("
            SELECT 
                Tanggal_Berlaku as tgl_update,
                AVG(Harga_Satuan_Butir) as harga_rata,
                MAX(CASE WHEN Jenis_Telur = 'TB' THEN Harga_Satuan_Butir END) as harga_tb,
                MAX(CASE WHEN Jenis_Telur = 'TM' THEN Harga_Satuan_Butir END) as harga_tm
            FROM tbl_harga_telur
            WHERE Tanggal_Berlaku >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY Tanggal_Berlaku
            ORDER BY Tanggal_Berlaku DESC
            LIMIT 7
        ");
        return $query;
    }

    public function getPenjualanTrend()
    {
        // OPTIMIZED: Added date filter in both subqueries before UNION
        // This significantly reduces data scanning
        $query = $this->db->query("
            SELECT tgl_penjualan, SUM(grosir) as grosir, SUM(eceran) as eceran 
            FROM (
                SELECT tgl_penjualan, total_harga as grosir, 0 as eceran 
                FROM tbl_penjualan_grosir
                WHERE tgl_penjualan >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                
                UNION ALL
                
                SELECT tgl_penjualan, 0 as grosir, total_rp as eceran 
                FROM tbl_penjualan_eceran
                WHERE tgl_penjualan >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            ) as combined
            GROUP BY tgl_penjualan
            ORDER BY tgl_penjualan DESC
            LIMIT 7
        ");
        return $query;
    }

    public function getPengeluaranTrend()
    {
        // OPTIMIZED: Added date filter
        $query = $this->db->query("
            SELECT tgl_pengeluaran, SUM(nominal) as total 
            FROM tbl_pengeluaran_operasional
            WHERE tgl_pengeluaran >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY tgl_pengeluaran 
            ORDER BY tgl_pengeluaran DESC
            LIMIT 30
        ");
        return $query;
    }

    public function getPengeluaranComposition()
    {
        $query = $this->db->query("SELECT kategori as label, SUM(nominal) as value 
            FROM tbl_pengeluaran_operasional 
            GROUP BY kategori");
        return $query;
    }
}
