<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vitamin extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model("Vitamin_model");

		// HAPUS LOAD MODEL SUPPLIER (Tidak butuh lagi)
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data["title"] = "Data Stok Telur"; // Ganti judul biar sesuai
		$data["actor"] = "Stok Telur";

		// Pastikan di Model fungsi getSupplier() sudah Anda ubah query-nya (hapus join)
		// atau ganti jadi getAll() jika getSupplier() sudah dihapus total.
		// Asumsi: Anda pakai kode model terakhir saya yang masih ada function getSupplier() tapi tanpa Join.
		$data["vitamins"] = $this->Vitamin_model->getSupplier();

		$this->load->view('vitamin/list', $data);
	}

	public function tambah()
	{
		$data["title"] = "Tambah Jenis Telur";
		$vitamin = $this->Vitamin_model;
		$validation = $this->form_validation;
		$validation->set_rules($vitamin->rules());

		// HAPUS BARIS INI (Penyebab Error):
		// $data["suppliers"]=$this->Vitamin_model->get_supplier();

		if ($validation->run()) {
			$vitamin->simpan();
			$this->session->set_flashdata('success', 'Berhasil ditambahkan!');
		}

		$this->load->view("vitamin/tambah", $data);
	}

	public function ubah($id = null)
	{
		$data["title"] = "Ubah Data Stok";
		if (!isset($id)) redirect('vitamin');

		$vitamin = $this->Vitamin_model;
		$validation = $this->form_validation;
		$validation->set_rules($vitamin->rules());

		if ($validation->run()) {
			$vitamin->update();
			$this->session->set_flashdata('success', 'Berhasil diubah!');
		}

		// HAPUS BARIS INI JUGA:
		// $data["suppliers"]=$this->Vitamin_model->get_supplier();

		$data["vitamin"] = $vitamin->getById($id);
		if (!$data["vitamin"]) show_404();

		$this->load->view("vitamin/ubah", $data);
	}

	public function hapus($id = null)
	{
		if (!isset($id)) show_404();

		if ($this->Vitamin_model->delete($id)) {
			redirect(site_url('vitamin'));
		}
	}
}
