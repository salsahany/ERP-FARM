<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vitamin_masuk_model extends CI_Model
{
    private $_table = "tbl_vitamin_masuk";

    public $id_input;
    public $merk;
    public $nama_cus; // BERUBAH: Dulu $id_supplier
    public $tgl_masuk;
    public $harga;
    public $jumlah;
    public $total_harga;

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

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        $this->db->order_by('tgl_masuk', 'DESC');
        return $this->db->get($this->_table)->result();
    }

    public function getMerk()
    {
            $query = $this->db->query("SELECT * FROM tbl_vitamin ");
            return $query->result();
    }
    
    // FUNCTION get_supplier() SUDAH DIHAPUS DISINI KARENA TIDAK DIPERLUKAN LAGI

    public function getSupplier($limit = 100, $offset = 0)
    {
            // DIUBAH: Inner Join dihapus, langsung ambil dari tabel utama
            $this->db->select('*');
            $this->db->from('tbl_vitamin_masuk');
            $this->db->order_by('tgl_masuk', 'DESC');
            $this->db->limit($limit, $offset);
            return $this->db->get()->result();
    }

    public function updateStok()
    {
            $post = $this->input->post();
            $query = $this->db->query("UPDATE tbl_vitamin SET stok = stok + $post[jumlah], tgl_update = '$post[tgl_update]' WHERE merk = '$post[merk]'");
            return $query;
    }

    public function ubahStok()
    {
            $post = $this->input->post();
            $query = $this->db->query("UPDATE tbl_vitamin SET stok = stok - $post[fix_jml], tgl_update = '$post[tgl_update]' WHERE merk = '$post[merk]'");
            return $query;
    }
    
    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_input" => $id])->row();
    }

    public function simpan()
    {
        $post = $this->input->post();
        $this->id_input = uniqid();
        $this->merk = $post["merk"];
        
        // DIUBAH: id_supplier jadi nama_cus
        $this->nama_cus = $post["nama_cus"];
        
        $this->tgl_masuk = $post["tgl_masuk"];
        $this->harga = htmlspecialchars($post["harga"], ENT_QUOTES);
        $this->jumlah = htmlspecialchars($post["jumlah"], ENT_QUOTES);
        $this->total_harga = $post["total_harga"];
        $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $data= array(
            'merk' => $post["merk"],
            
            // DIUBAH: id_supplier jadi nama_cus
            'nama_cus' => $post["nama_cus"],
            
            'tgl_masuk' => $post["tgl_masuk"],
            'harga' => htmlspecialchars($post["harga"], ENT_QUOTES),
            'jumlah' => htmlspecialchars($post["jumlah"], ENT_QUOTES),
            'total_harga' => $post["total_harga"]
        );

       
        $this->db->where('id_input',$post['id']);
        $this->db->update($this->_table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_input" => $id));
    }
}
