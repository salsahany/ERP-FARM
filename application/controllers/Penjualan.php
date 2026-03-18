<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Penjualan_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data["title"] = "Data Penjualan";
        $data["penjualan"] = $this->Penjualan_model->getAllPenjualan();
        $this->load->view('penjualan/list', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('tgl_penjualan', 'Tanggal', 'required');
        $this->form_validation->set_rules('jenis_penjualan', 'Jenis', 'required');
        $this->form_validation->set_rules('jumlah_kg', 'Jumlah (Kg)', 'required|numeric');
        $this->form_validation->set_rules('harga_per_kg', 'Harga per Kg', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data["title"] = "Tambah Penjualan";
            $this->load->view('penjualan/add', $data);
        } else {
            $data = [
                'tgl_penjualan' => $this->input->post('tgl_penjualan'),
                'jenis_penjualan' => $this->input->post('jenis_penjualan'),
                'nama_pembeli' => $this->input->post('nama_pembeli'),
                'jumlah_kg' => $this->input->post('jumlah_kg'),
                'harga_per_kg' => $this->input->post('harga_per_kg'),
                'total_harga' => $this->input->post('jumlah_kg') * $this->input->post('harga_per_kg')
            ];

            if ($this->Penjualan_model->addPenjualan($data)) {
                $this->session->set_flashdata('message', 'Data penjualan berhasil disimpan');
                redirect('penjualan');
            } else {
                $this->session->set_flashdata('message', 'Gagal menyimpan data');
                redirect('penjualan/add');
            }
        }
    }
}
