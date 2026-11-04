<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vitamin_masuk extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->load->model("Vitamin_masuk_model");
		// HAPUS: $this->load->model("Supplier_model"); 
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data["title"] = "Data Vitamin Masuk";
		$data["actor"] = "Vitamin Masuk";

		// Model function sekarang bernama getSupplier() tapi isinya ambil semua data penjualan
		$data["vitamin_masuk"] = $this->Vitamin_masuk_model->getSupplier();
		$this->load->view('vitamin_masuk/list', $data);
	}

	public function tambah()
	{
		$data["title"] = "Tambah Data Vitamin Masuk";
		$vitamin_masuk = $this->Vitamin_masuk_model;

		// HAPUS variabel update_stok karena fungsinya sudah dihapus di model
		// $update_stok = $this->Vitamin_masuk_model; 

		$validation = $this->form_validation;
		$validation->set_rules($vitamin_masuk->rules());

		// HAPUS: $data["suppliers"] karena sekarang input manual

		$data["merks"] = $this->Vitamin_masuk_model->getMerk();

		if ($validation->run()) {
			$vitamin_masuk->simpan();
			$vitamin_masuk->updateStok();

			$this->session->set_flashdata('success', 'Berhasil ditambahkan!');
		}

		$this->load->view("vitamin_masuk/tambah", $data);
	}

	public function ubah($id = null)
	{
		$data["title"] = "Ubah Data Vitamin Masuk";
		if (!isset($id)) redirect('vitamin_masuk');

		$vitamin_masuk = $this->Vitamin_masuk_model;
		$validation = $this->form_validation;
		$validation->set_rules($vitamin_masuk->rules());

		if ($validation->run()) {
			$vitamin_masuk->update();
			$vitamin_masuk->ubahStok();

			$this->session->set_flashdata('success', 'Berhasil diubah!');
		}

		// HAPUS: $data["suppliers"]

		$data["vitamin_masuk"] = $vitamin_masuk->getById($id);
		if (!$data["vitamin_masuk"]) show_404();

		$this->load->view("vitamin_masuk/ubah", $data);
	}

	public function hapus($id = null)
	{
		if (!isset($id)) show_404();
		
		$existing = $this->Vitamin_masuk_model->getById($id);
		if ($existing) {
			$this->db->set('stok', 'GREATEST(0, stok - ' . (float)$existing->jumlah . ')', FALSE);
			$this->db->where('merk', $existing->merk);
			$this->db->update('tbl_vitamin');
		}

		if ($this->Vitamin_masuk_model->delete($id)) {
			redirect(site_url('vitamin_masuk'));
		}
	}
}
