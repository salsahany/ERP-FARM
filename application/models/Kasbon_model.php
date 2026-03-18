<?php defined('BASEPATH') or exit('No direct script access allowed');

class Kasbon_model extends CI_Model
{
    private $_table = "tbl_kasbon";

    public function getAll()
    {
        $this->db->select('tbl_kasbon.*, tbl_pegawai.nama');
        $this->db->from($this->_table);
        $this->db->join('tbl_pegawai', 'tbl_kasbon.id_pegawai = tbl_pegawai.id_pegawai');
        $this->db->order_by('tbl_kasbon.id_kasbon', 'DESC');
        return $this->db->get()->result();
    }

    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_kasbon" => $id])->row();
    }

    public function simpan()
    {
        $post = $this->input->post();
        $this->id_pegawai = $post["id_pegawai"];
        $this->tanggal_pinjam = $post["tanggal_pinjam"];
        $this->jumlah_kasbon = $post["jumlah_kasbon"];
        $this->status_potong = 'belum'; // Default
        $this->db->insert($this->_table, $this);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_kasbon" => $id));
    }
}
