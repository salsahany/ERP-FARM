<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Pengeluaran_model");
        $this->load->model("Supplier_model"); // To load suppliers for dropdown
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data["title"] = "Data Pengeluaran Operasional";
        $data["pengeluaran"] = $this->Pengeluaran_model->getAllPengeluaran();
        $this->load->view('pengeluaran/list', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('tgl_pengeluaran', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required');
        $this->form_validation->set_rules('qty', 'Qty', 'required|numeric');
        $this->form_validation->set_rules('harga_satuan', 'Harga Satuan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data["title"] = "Tambah Pengeluaran";
            $data["supplier"] = $this->Supplier_model->getAll();
            $this->load->view('pengeluaran/add', $data);
        } else {
            $qty = $this->input->post('qty');
            $harga = $this->input->post('harga_satuan');
            $total = $qty * $harga;

            $data = [
                'tgl_pengeluaran' => $this->input->post('tgl_pengeluaran'),
                'kategori' => $this->input->post('kategori'),
                'nama_barang' => $this->input->post('nama_barang'),
                'qty' => $qty,
                'harga_satuan' => $harga,
                'nominal' => $total, // Total calculated
                'id_supplier' => $this->input->post('id_supplier')
            ];

            if ($this->Pengeluaran_model->addPengeluaran($data)) {
                $this->session->unset_userdata('message');
                $this->session->set_flashdata('message', 'Data pengeluaran berhasil disimpan');
                redirect('pengeluaran');
            } else {
                $this->session->set_flashdata('message', 'Gagal menyimpan data');
                redirect('pengeluaran/add');
            }
        }
    }
}
