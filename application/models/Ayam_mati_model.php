<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Ayam_mati_model extends CI_Model
{
    private $_table = "tbl_ayam_mati";

    public $id_input;
    public $jenis;
    public $id_supplier;
    public $id_kandang;
    public $tgl_mati;
    public $jumlah;

    public function rules()
    {
        return [
            ['field' => 'jumlah',
            'label' => 'Jumlah',
            'rules' => 'numeric']
        ];
    }

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        return $this->db->get($this->_table)->result();
    }
    
    public function getKandang()
    {
            $query = $this->db->query("SELECT * FROM tbl_kandang");
            return $query->result();
    }
    
    public function get_supplier()
    {
            // $query = $this->db->query("SELECT * FROM tbl_ayam_mati INNER JOIN tbl_supplier ON tbl_ayam_mati.id_supplier=tbl_supplier.id_supplier ");
            $query = $this->db->query("SELECT * FROM tbl_supplier");
            return $query->result();
    }

    public function getSupplier()
    {
            $query = $this->db->query("SELECT * FROM tbl_ayam_mati INNER JOIN tbl_supplier ON tbl_ayam_mati.id_supplier=tbl_supplier.id_supplier ");
            return $query->result();
    }

    public function getRelation($limit = 100, $offset = 0)
    {
        $this->db->select('tbl_ayam_mati.*, tbl_supplier.nama AS nama_supplier, tbl_kandang.nama_kandang');
        $this->db->from('tbl_ayam_mati');
        $this->db->join('tbl_supplier', 'tbl_ayam_mati.id_supplier=tbl_supplier.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_ayam_mati.id_kandang=tbl_kandang.id_kandang');
        $this->db->order_by('tbl_ayam_mati.tgl_mati', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function getJenisAyam()
    {
            $query = $this->db->query("SELECT * FROM tbl_ayam");
            return $query->result();
    }

    public function updateKandang()
    {
        $post = $this->input->post();
        $kandang = $this->db->get_where('tbl_kandang', ['id_kandang' => $post['id_kandang']])->row();
        if ($kandang && $kandang->jml_ayam >= $post['jumlah']) {
            $this->db->set('jml_ayam', 'jml_ayam - ' . (int)$post['jumlah'], FALSE);
            $this->db->set('tgl_update', $post['tgl_update']);
            $this->db->where('id_kandang', $post['id_kandang']);
            $this->db->update('tbl_kandang');
            return true;
        }
        return false;
    }

    public function updateAyam()
    {
        $post = $this->input->post();
        $ayam = $this->db->get_where('tbl_ayam', ['jenis' => $post['jenis']])->row();
        if ($ayam && $ayam->jumlah >= $post['jumlah']) {
            $this->db->set('jumlah', 'jumlah - ' . (int)$post['jumlah'], FALSE);
            $this->db->where('jenis', $post['jenis']);
            $this->db->update('tbl_ayam');
            return true;
        }
        return false;
    }

    public function ubahStok_ayam_edit()
    {
        $post = $this->input->post();
        $this->db->set('jumlah', 'jumlah + ' . (int)$post['fix_jml'] . ' - ' . (int)$post['jumlah'], FALSE);
        $this->db->where('jenis', $post['jenis']);
        $this->db->update('tbl_ayam');
        return $this->db->affected_rows() > 0;
    }

    public function ubahStok_kandang_edit()
    {
        $post = $this->input->post();
        $this->db->set('jml_ayam', 'jml_ayam + ' . (int)$post['fix_jml'] . ' - ' . (int)$post['jumlah'], FALSE);
        $this->db->set('tgl_update', $post['tgl_update']);
        $this->db->where('id_kandang', $post['id_kandang']);
        $this->db->update('tbl_kandang');
        return $this->db->affected_rows() > 0;
    }

    public function reverseKandang($jumlah, $id_kandang)
    {
        $this->db->set('jml_ayam', 'jml_ayam + ' . (int)$jumlah, FALSE);
        $this->db->where('id_kandang', $id_kandang);
        $this->db->update('tbl_kandang');
    }

    public function reverseAyam($jumlah, $jenis)
    {
        $this->db->set('jumlah', 'jumlah + ' . (int)$jumlah, FALSE);
        $this->db->where('jenis', $jenis);
        $this->db->update('tbl_ayam');
    }

    public function getKandangStock($id_kandang)
    {
        $kandang = $this->db->get_where('tbl_kandang', ['id_kandang' => $id_kandang])->row();
        return $kandang ? $kandang->jml_ayam : 0;
    }
    
    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_input" => $id])->row();
    }

    public function simpan()
    {
        $post = $this->input->post();
        $this->id_input = uniqid();
        $this->jenis = $post["jenis"];
        $this->id_supplier = $post["id_supplier"];
        $this->id_kandang = $post["id_kandang"];
        $this->tgl_mati = $post["tgl_mati"];
        $this->jumlah = htmlspecialchars($post["jumlah"], ENT_QUOTES);
        $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $data= array(
            'jenis' => $post["jenis"],
            'id_supplier' => $post["id_supplier"],
            'id_kandang' => $post["id_kandang"],
            'tgl_mati' => $post["tgl_mati"],
            'jumlah' => htmlspecialchars($post["jumlah"], ENT_QUOTES)
        );

        
        $this->db->where('id_input',$post['id']);
        $this->db->update($this->_table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_input" => $id));
    }

    // --- FUNGSI BARU UNTUK AJAX DITAMBAHKAN DI SINI ---

    // 1. Mengambil jumlah mati PADA tanggal yang dipilih
    public function getMatiByDate($id_kandang, $tanggal)
    {
        $this->db->select_sum('jumlah', 'total_mati');
        $this->db->from($this->_table);
        $this->db->where('id_kandang', $id_kandang);
        $this->db->where('DATE(tgl_mati)', $tanggal); // Menggunakan tgl_mati
        return $this->db->get()->row();
    }

    // 2. Mengambil total semua kematian SEBELUM tanggal yang dipilih
    public function getTotalMatiBeforeDate($id_kandang, $tanggal, $tgl_ci)
    {
        $this->db->select_sum('jumlah', 'total_mati_kumulatif');
        $this->db->from($this->_table);
        $this->db->where('id_kandang', $id_kandang);
        $this->db->where('DATE(tgl_mati) >=', $tgl_ci); // Hanya hitung kematian setelah ayam masuk
        $this->db->where('DATE(tgl_mati) <', $tanggal); // Hanya hitung kematian SEBELUM hari ini
        return $this->db->get()->row();
    }

    // --- AKHIR FUNGSI BARU ---


    // Laporan Model
    
    public function view_by_date($date){
        $this->db->select('*');
        $this->db->from('tbl_ayam_mati'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_ayam_mati.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_ayam_mati.id_kandang');
        $this->db->where('DATE(tgl_mati)', date('Y-m-d', strtotime($date))); // Tambahkan where tanggal nya
            
        return $this->db->get()->result();// Tampilkan data tbl_ayam_mati sesuai tanggal yang diinput oleh user pada filter
      }
        
      public function view_by_month($month, $year){
        $this->db->select('*');
        $this->db->from('tbl_ayam_mati'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_ayam_mati.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_ayam_mati.id_kandang');
        $this->db->where('MONTH(tgl_mati)', $month); // Tambahkan where bulan
        $this->db->where('YEAR(tgl_mati)', $year); // Tambahkan where tahun
            
        return $this->db->get()->result(); // Tampilkan data tbl_ayam_mati sesuai bulan dan tahun yang diinput oleh user pada filter
      }
        
      public function view_by_year($year){
        $this->db->select('*');
        $this->db->from('tbl_ayam_mati'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_ayam_mati.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_ayam_mati.id_kandang');
        $this->db->where('YEAR(tgl_mati)', $year); // Tambahkan where tahun
            
        return $this->db->get()->result(); // Tampilkan data tbl_ayam_mati sesuai tahun yang diinput oleh user pada filter
      }
        
      public function view_by_interval($tgl_awal, $tgl_akhir){
        $this->db->select('*');
        $this->db->from('tbl_ayam_mati'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_ayam_mati.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_ayam_mati.id_kandang');
        $CI = get_instance();
        $CI->db->where("DATE(tgl_mati) BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        // $this->db->where('YEAR(tgl_mati) BETWEEN', $tgl_awal AND $tgl_akhir);
            
        return $this->db->get()->result(); // Tampilkan data tbl_ayam_mati sesuai tahun yang diinput oleh user pada filter
      }
        
      public function view_all(){
        $this->db->select('*');
        $this->db->from('tbl_ayam_mati'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_ayam_mati.id_supplier');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_ayam_mati.id_kandang');
        $this->db->order_by('tgl_mati', 'DESC');
        $this->db->limit(100);
        return $this->db->get()->result(); // Tampilkan (max 100) semua data tbl_ayam_mati
      }
        
        public function option_tahun(){
            $this->db->select('YEAR(tgl_mati) AS tahun'); // Ambil Tahun dari field tgl_mati
            $this->db->from('tbl_ayam_mati'); // select ke tabel tbl_ayam_mati
            $this->db->order_by('YEAR(tgl_mati)'); // Urutkan berdasarkan tahun secara Ascending (ASC)
            $this->db->group_by('YEAR(tgl_mati)'); // Group berdasarkan tahun pada field tgl_mati
            
            return $this->db->get()->result(); // Ambil data pada tabel tbl_ayam_mati sesuai kondisi diatas
        }
}