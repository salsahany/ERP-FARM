<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pakan_masuk_model extends CI_Model
{
    private $_table = "tbl_pakan_masuk";

    public $id_input;
    public $merk;
    public $id_supplier;
    public $tgl_masuk;
    public $harga;
    public $jumlah;
    public $total_harga;
    public $status_pembayaran;
    public $jumlah_dibayar;
    public $sisa_tagihan;

    public function rules()
    {
        return [
            ['field' => 'jumlah',
            'label' => 'Stok',
            'rules' => 'numeric'],

            ['field' => 'harga',
            'label' => 'Harga',
            'rules' => 'numeric']
        ];
    }

    function pakan_masuk_list(){
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_pakan_masuk.id_supplier=tbl_supplier.id_supplier', 'inner');
        return $this->db->get()->result();
    }

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        $this->db->order_by('tgl_masuk', 'DESC');
        return $this->db->get($this->_table)->result();
    }

    public function view_all(){
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_pakan_masuk.id_supplier');
        $this->db->order_by('tgl_masuk', 'DESC');
        $this->db->limit(100);
        return $this->db->get()->result(); 
    }
        
    public function option_tahun(){
        $this->db->select('YEAR(tgl_masuk) AS tahun'); 
        $this->db->from('tbl_pakan_masuk'); 
        $this->db->order_by('YEAR(tgl_masuk)'); 
        $this->db->group_by('YEAR(tgl_masuk)'); 
        
        return $this->db->get()->result(); 
    }

    public function getSupplier() {
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_pakan_masuk.id_supplier');
        return $this->db->get()->result();
    }

    public function get_supplier() {
        return $this->db->get('tbl_supplier')->result();
    }

    public function getMerk() {
        return $this->db->get('tbl_pakan')->result();
    }

    public function getStok($merk) {
        $this->db->select('stok');
        $this->db->where('merk', $merk);
        $result = $this->db->get('tbl_pakan')->row();
        return $result ? $result->stok : 0;
    }

    public function simpan() {
        $post = $this->input->post();
        $this->id_input = uniqid();
        $this->merk = $post["merk"];
        $this->id_supplier = $post["id_supplier"];
        $this->tgl_masuk = $post["tgl_masuk"];
        $this->harga = $post["harga"];
        $this->jumlah = $post["jumlah"];
        $this->total_harga = $post["total_harga"];
        
        $this->jumlah_dibayar = isset($post["jumlah_dibayar"]) ? (int)$post["jumlah_dibayar"] : 0;
        
        if ($this->jumlah_dibayar > $this->total_harga) {
            $this->jumlah_dibayar = $this->total_harga;
        }
        
        $this->sisa_tagihan = $this->total_harga - $this->jumlah_dibayar;
        $this->status_pembayaran = ($this->sisa_tagihan <= 0) ? 'Lunas' : 'Hutang';
        
        $insert = $this->db->insert($this->_table, $this);
        
        if ($insert && $this->jumlah_dibayar > 0) {
            $data_pembayaran = [
                'id_input' => $this->id_input,
                'tgl_pembayaran' => $this->tgl_masuk,
                'nominal_bayar' => $this->jumlah_dibayar,
                'keterangan' => 'Pembayaran Awal (DP) saat Pembelian'
            ];
            $this->db->insert('tbl_hutang_pembayaran', $data_pembayaran);
        }
        
        return $insert;
    }

    public function updateStok() {
        $post = $this->input->post();
        $jumlah = (int)$post["jumlah"];
        $merk = $post["merk"];
        $this->db->set('stok', 'stok + ' . $jumlah, FALSE);
        $this->db->where('merk', $merk);
        return $this->db->update('tbl_pakan');
    }

    public function getById($id) {
        $this->db->where('id_input', $id);
        return $this->db->get($this->_table)->row();
    }

    public function update() {
        $post = $this->input->post();
        $this->id_input = $post["id_input"];
        $this->merk = $post["merk"];
        $this->id_supplier = $post["id_supplier"];
        $this->tgl_masuk = $post["tgl_masuk"];
        $this->harga = $post["harga"];
        $this->jumlah = $post["jumlah"];
        $this->total_harga = $post["total_harga"];
        
        $this->db->where('id_input', $this->id_input);
        return $this->db->update($this->_table, $this);
    }

    public function ubahStok() {
        $post = $this->input->post();
        $merk = $post["merk"];
        $fix_jml = (int)$post["fix_jml"]; // Old amount to reverse
        $jumlah = (int)$post["jumlah"]; // New amount to add
        
        // Subtract old amount, add new amount
        $this->db->set('stok', 'stok - ' . $fix_jml . ' + ' . $jumlah, FALSE);
        $this->db->where('merk', $merk);
        return $this->db->update('tbl_pakan');
    }

    public function delete($id) {
        $this->db->where('id_input', $id);
        return $this->db->delete($this->_table);
    }

    public function hapus_transaksi($id_input) {
        $this->db->where('id_input', $id_input);
        return $this->db->delete($this->_table);
    }

    public function updateStok_keluar($jumlah, $merk, $tgl_update = null) {
        $jumlah = (int)$jumlah;
        $this->db->set('stok', 'stok - ' . $jumlah, FALSE);
        $this->db->where('merk', $merk);
        return $this->db->update('tbl_pakan');
    }

    public function getRiwayatCicilan($id_input)
    {
        $this->db->where('id_input', $id_input);
        $this->db->order_by('tgl_pembayaran', 'ASC');
        return $this->db->get('tbl_hutang_pembayaran')->result();
    }

    public function bayarCicilan($id_input, $nominal_bayar, $tgl_pembayaran, $keterangan = '')
    {
        $this->db->trans_start();

        // Ambil data transaksi
        $this->db->where('id_input', $id_input);
        $pakan = $this->db->get($this->_table)->row();

        if (!$pakan) {
            return ['status' => false, 'msg' => 'Data pembelian tidak ditemukan.'];
        }

        if ($pakan->status_pembayaran == 'Lunas' || $pakan->sisa_tagihan <= 0) {
            return ['status' => false, 'msg' => 'Hutang ini sudah lunas.'];
        }

        if ($nominal_bayar > $pakan->sisa_tagihan) {
            $nominal_bayar = $pakan->sisa_tagihan; // Cegah bayar berlebih
        }

        // Catat riwayat
        $data_pembayaran = [
            'id_input' => $id_input,
            'tgl_pembayaran' => $tgl_pembayaran,
            'nominal_bayar' => $nominal_bayar,
            'keterangan' => $keterangan
        ];
        $this->db->insert('tbl_hutang_pembayaran', $data_pembayaran);

        // Update tagihan
        $sisa_baru = $pakan->sisa_tagihan - $nominal_bayar;
        $dibayar_baru = $pakan->jumlah_dibayar + $nominal_bayar;
        $status_baru = ($sisa_baru <= 0) ? 'Lunas' : 'Hutang';

        $this->db->set('sisa_tagihan', $sisa_baru);
        $this->db->set('jumlah_dibayar', $dibayar_baru);
        $this->db->set('status_pembayaran', $status_baru);
        $this->db->where('id_input', $id_input);
        $this->db->update($this->_table);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['status' => false, 'msg' => 'Gagal menyimpan cicilan.'];
        }

        return ['status' => true, 'msg' => 'Cicilan berhasil dibayar. Sisa: Rp ' . number_format($sisa_baru, 0, ',', '.')];
    }

    public function view_by_date($tgl) {
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_pakan_masuk.id_supplier');
        $this->db->where('DATE(tgl_masuk)', $tgl);
        return $this->db->get()->result();
    }

    public function view_by_month($bulan, $tahun) {
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_pakan_masuk.id_supplier');
        $this->db->where('MONTH(tgl_masuk)', $bulan);
        $this->db->where('YEAR(tgl_masuk)', $tahun);
        return $this->db->get()->result();
    }

    public function view_by_year($tahun) {
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_pakan_masuk.id_supplier');
        $this->db->where('YEAR(tgl_masuk)', $tahun);
        return $this->db->get()->result();
    }

    public function view_by_interval($tgl_awal, $tgl_akhir) {
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_pakan_masuk.id_supplier');
        $this->db->where('DATE(tgl_masuk) >=', $tgl_awal);
        $this->db->where('DATE(tgl_masuk) <=', $tgl_akhir);
        return $this->db->get()->result();
    }
}