<?php defined('BASEPATH') or exit('No direct script access allowed');

class Vitamin_model extends CI_Model
{
	private $_table = "tbl_vitamin";

	public $id_vitamin;
	public $merk;
	public $stok;
	public $tgl_update; // 1. Tambahkan properti ini

	public function rules()
	{
		return [
			[
				'field' => 'stok',
				'label' => 'Stok',
				'rules' => 'numeric'
			]
		];
	}

	public function getAll()
	{
		return $this->db->get($this->_table)->result();
	}

	// Fungsi ini bisa dihapus jika sudah tidak dipakai di controller
	public function getSupplier()
	{
		$query = $this->db->get($this->_table);
		return $query->result();
	}

	public function getById($id)
	{
		return $this->db->get_where($this->_table, ["id_vitamin" => $id])->row();
	}

	public function simpan()
	{
		// Set zona waktu agar jamnya sesuai WIB
		date_default_timezone_set('Asia/Jakarta');

		$post = $this->input->post();
		$this->id_vitamin = uniqid();
		$this->merk = htmlspecialchars($post["merk"], ENT_QUOTES);
		$this->stok = htmlspecialchars($post["stok"], ENT_QUOTES);

		// 2. Isi tgl_update dengan waktu sekarang
		$this->tgl_update = date('Y-m-d H:i:s');

		$this->db->insert($this->_table, $this);
	}

	public function update()
	{
		// Set zona waktu agar jamnya sesuai WIB
		date_default_timezone_set('Asia/Jakarta');

		$post = $this->input->post();
		$data = array(
			'merk' => htmlspecialchars($post["merk"], ENT_QUOTES),
			'stok' => htmlspecialchars($post["stok"], ENT_QUOTES),

			// 3. Update tgl_update dengan waktu sekarang saat diedit
			'tgl_update' => date('Y-m-d H:i:s')
		);

		$this->db->where('id_vitamin', $post['id']);
		$this->db->update($this->_table, $data);
	}

	public function delete($id)
	{
		return $this->db->delete($this->_table, array("id_vitamin" => $id));
	}
}
