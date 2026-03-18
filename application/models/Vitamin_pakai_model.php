<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vitamin_pakai_model extends CI_Model
{
    private $_table = "tbl_vitamin_pakai";

    public $id_input;
    public $merk;
    public $tgl_input;
    public $waktu_input;
    public $id_user;
    public $id_kandang;
    public $jumlah;

    public function rules()
    {
        return [
            ['field' => 'jumlah',
            'label' => 'Jumlah',
            'rules' => 'numeric']
        ];
    }

    public function getRelation($limit = 100, $offset = 0)
    {
        $this->db->select('tbl_vitamin_pakai.*, tbl_user.nama, tbl_kandang.nama_kandang');
        $this->db->from('tbl_vitamin_pakai');
        $this->db->join('tbl_user', 'tbl_vitamin_pakai.id_user=tbl_user.id_user');
        $this->db->join('tbl_kandang', 'tbl_vitamin_pakai.id_kandang=tbl_kandang.id_kandang');
        $this->db->order_by('tbl_vitamin_pakai.tgl_input', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function getMerk()
    {
            $query = $this->db->query("SELECT * FROM tbl_vitamin ");
            return $query->result();
    }

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        $this->db->order_by('tgl_input', 'DESC');
        return $this->db->get($this->_table)->result();
    }
    
    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_input" => $id])->row();
    }

    public function updateStok_keluar()
    {
            $post = $this->input->post();
            $query = $this->db->query("UPDATE tbl_vitamin SET stok = stok - $post[jumlah], tgl_update = '$post[tgl_update]' WHERE merk = '$post[merk]'");
            return $query;
    }

    public function ubahStok_keluar()
    {
            $post = $this->input->post();
            $query = $this->db->query("UPDATE tbl_vitamin SET stok = stok + $post[fix_jml], tgl_update = '$post[tgl_update]' WHERE merk = '$post[merk]'");
            return $query;
    }

    public function simpan()
    {
        $post = $this->input->post();
        $this->id_input = uniqid();
        $this->merk = $post["merk"];
        $this->tgl_input = $post["tgl_input"];
        $this->waktu_input = $post["waktu_input"];
        $this->id_user = $post["id_user"];
        $this->id_kandang = $post["id_kandang"];
        $this->jumlah = htmlspecialchars($post["jumlah"], ENT_QUOTES);
        $this->db->insert($this->_table, $this);
    }

    public function update()
    {
        $post = $this->input->post();
        $data= array(
            'merk' => $post["merk"],
            'tgl_input' => $post["tgl_input"],
            'waktu_input' => $post["waktu_input"],
            'id_user' => $post["id_user"],
            'id_kandang' => $post["id_kandang"],
            'jumlah' => htmlspecialchars($post["jumlah"], ENT_QUOTES),
        );

       
        $this->db->where('id_input',$post['id']);
        $this->db->update($this->_table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_input" => $id));
    }
}