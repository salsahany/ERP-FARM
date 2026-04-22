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

    public function getHistory($id_kasbon)
    {
        return $this->db->get_where('tbl_kasbon_pembayaran', ["id_kasbon" => $id_kasbon])->result();
    }

    public function addPayment($id_kasbon, $jumlah)
    {
        // 1. Record in history
        $data_history = [
            'id_kasbon' => $id_kasbon,
            'tanggal_pembayaran' => date('Y-m-d H:i:s'),
            'jumlah_pembayaran' => $jumlah
        ];
        $this->db->insert('tbl_kasbon_pembayaran', $data_history);

        // 2. Update total paid in tbl_kasbon
        $kasbon = $this->getById($id_kasbon);
        $new_total_paid = $kasbon->pembayaran + $jumlah;
        
        $data_update = [
            'pembayaran' => $new_total_paid
        ];

        // 3. Update status if fully paid
        if ($new_total_paid >= $kasbon->jumlah_kasbon) {
            $data_update['status_potong'] = 'sudah';
        }

        $this->db->update($this->_table, $data_update, ['id_kasbon' => $id_kasbon]);
        return true;
    }

    public function simpan()
    {
        $post = $this->input->post();
        $data = [
            'id_pegawai' => $post["id_pegawai"],
            'tanggal_pinjam' => $post["tanggal_pinjam"],
            'jumlah_kasbon' => $post["jumlah_kasbon"],
            'pembayaran' => 0,
            'status_potong' => 'belum'
        ];
        $this->db->insert($this->_table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_kasbon" => $id));
    }
}
