<?php defined('BASEPATH') or exit('No direct script access allowed');

class Penjualan_grosir_model extends CI_Model
{
    private $_table = "tbl_penjualan_grosir";

    /**
     * Get all data with pagination support
     * OPTIMIZED: Added limit and specific column selection
     */
    public function getAll($limit = 1000, $offset = 0)
    {
        // Select specific columns (avoid SELECT *)
        $this->db->select('id_grosir, tgl_penjualan, nama_pembeli, jenis_telur, jumlah_butir, harga_per_butir, total_harga, status_pembayaran, jumlah_dibayar, sisa_tagihan');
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
        // 0. Cek Stok Terlebih Dahulu
        $jml_butir = (int)$data['jumlah_butir'];
        $stok_db = $this->db->get('tbl_telur')->row();
        
        if (!$stok_db || $stok_db->jumlah < $jml_butir) {
            return ['status' => false, 'msg' => 'Stok telur tidak mencukupi! Sisa stok saat ini: ' . ($stok_db ? $stok_db->jumlah : 0) . ' butir.'];
        }

        $this->db->trans_start(); 

        // 1. Masukkan Data Penjualan
        $this->db->insert($this->_table, $data);
        $insert_id = $this->db->insert_id();

        // 1.5. Jika ada DP (jumlah_dibayar > 0), masukkan ke riwayat cicilan
        if (isset($data['jumlah_dibayar']) && $data['jumlah_dibayar'] > 0) {
            $this->db->insert('tbl_piutang_pembayaran', [
                'id_grosir' => $insert_id,
                'tgl_pembayaran' => $data['tgl_penjualan'],
                'nominal_bayar' => $data['jumlah_dibayar'],
                'keterangan' => 'Pembayaran Uang Muka (DP) / Lunas Awal'
            ]);
        }

        // 2. Kurangi Stok Telur
        // Estimasi berat: 1 butir * 0.0625 kg (62.5g)
        $est_berat_kg = $jml_butir * 0.0625; 

        // Update tbl_telur - Mengurangi stok
        $this->db->set('jumlah', 'jumlah - ' . $jml_butir, FALSE);
        $this->db->set('berat', 'berat - ' . $est_berat_kg, FALSE);
        $this->db->update('tbl_telur');

        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            return ['status' => false, 'msg' => 'Terjadi kesalahan sistem saat menyimpan data.'];
        }
        return ['status' => true, 'msg' => 'Berhasil disimpan'];
    }

    public function getRiwayatCicilan($id_grosir)
    {
        $this->db->where('id_grosir', $id_grosir);
        $this->db->order_by('tgl_pembayaran', 'ASC');
        $this->db->order_by('id_pembayaran', 'ASC');
        return $this->db->get('tbl_piutang_pembayaran')->result();
    }

    public function bayarCicilan($id_grosir, $nominal_bayar, $tgl_pembayaran, $keterangan)
    {
        $this->db->trans_start();

        // Get current transaction
        $grosir = $this->db->get_where($this->_table, ['id_grosir' => $id_grosir])->row();
        if (!$grosir) {
            return ['status' => false, 'msg' => 'Data penjualan tidak ditemukan.'];
        }

        if ($grosir->sisa_tagihan < $nominal_bayar) {
            return ['status' => false, 'msg' => 'Nominal bayar melebihi sisa tagihan!'];
        }

        $new_jumlah_dibayar = $grosir->jumlah_dibayar + $nominal_bayar;
        $new_sisa_tagihan = $grosir->sisa_tagihan - $nominal_bayar;
        $status_pembayaran = ($new_sisa_tagihan <= 0) ? 'Lunas' : 'Hutang';

        // Update tbl_penjualan_grosir
        $this->db->where('id_grosir', $id_grosir);
        $this->db->update($this->_table, [
            'jumlah_dibayar' => $new_jumlah_dibayar,
            'sisa_tagihan' => $new_sisa_tagihan,
            'status_pembayaran' => $status_pembayaran
        ]);

        // Insert riwayat
        $this->db->insert('tbl_piutang_pembayaran', [
            'id_grosir' => $id_grosir,
            'tgl_pembayaran' => $tgl_pembayaran,
            'nominal_bayar' => $nominal_bayar,
            'keterangan' => $keterangan
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['status' => false, 'msg' => 'Terjadi kesalahan sistem saat menyimpan pembayaran.'];
        }
        return ['status' => true, 'msg' => 'Pembayaran cicilan berhasil dicatat.'];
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