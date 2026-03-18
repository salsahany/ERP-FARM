<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Kasbon extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array("Kasbon_model", "Pegawai_model"));
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data["title"] = "Data Kasbon Karyawan";
        $data["actor"] = "Admin";
        $data["data_kasbon"] = $this->Kasbon_model->getAll();
        
        if($this->session->userdata('level')=='2'){
             // Simple access control as per previous patterns
             echo "Anda tidak boleh mengakses halaman ini!";
             return;
        }

        $this->load->view('kasbon/list', $data);
    }

    public function tambah()
    {
        $data["title"] = "Tambah Kasbon";
        $data["pegawai_list"] = $this->Pegawai_model->getAll();
        
        $this->form_validation->set_rules('id_pegawai', 'Pegawai', 'required');
        $this->form_validation->set_rules('jumlah_kasbon', 'Jumlah', 'required|numeric');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal', 'required');

        if ($this->form_validation->run()) {
            $this->Kasbon_model->simpan();
            $this->session->set_flashdata('success', 'Kasbon berhasil ditambahkan!');
            redirect(site_url('kasbon'));
        }

        $this->load->view("kasbon/tambah", $data);
    }

    public function hapus($id = null)
    {
        if (!isset($id)) show_404();
        
        if ($this->Kasbon_model->delete($id)) {
            redirect(site_url('kasbon'));
        }
    }
}
