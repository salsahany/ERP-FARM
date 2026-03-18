<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Harga_telur extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != "MASUK") {
            redirect(base_url("otentikasi"));
        }
        $this->load->model("Harga_telur_model");
        $this->load->library('form_validation');
        $this->load->helper('nocache');
    }

    public function index()
    {
        // Set no-cache headers untuk halaman list
        set_no_cache_headers();
        
        $data["title"] = "Data Harga Telur";
        $data["harga"] = $this->Harga_telur_model->getAll();
        $this->load->view('harga_telur/list', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('tanggal_berlaku', 'Tanggal Berlaku', 'required');
        $this->form_validation->set_rules('jenis_telur', 'Jenis Telur', 'required');
        $this->form_validation->set_rules('harga_satuan_butir', 'Harga Satuan per Butir', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data["title"] = "Tambah Harga Telur";
            $this->load->view('harga_telur/add', $data);
        } else {
            // Check if data already exists
            $existing = $this->Harga_telur_model->getById(
                $this->input->post('tanggal_berlaku'),
                $this->input->post('jenis_telur')
            );
            
            if ($existing) {
                $this->session->set_flashdata('error', 'Data harga untuk jenis telur ini pada tanggal tersebut sudah ada!');
                redirect('harga_telur/add');
                return;
            }
            
            $data = [
                'Tanggal_Berlaku' => $this->input->post('tanggal_berlaku'),
                'Jenis_Telur' => $this->input->post('jenis_telur'),
                'Satuan_Jual' => 'Butir', // Default value
                'Harga_Satuan_Butir' => $this->input->post('harga_satuan_butir')
            ];

            if ($this->Harga_telur_model->add($data)) {
                $this->session->unset_userdata('error'); // Clear potential error
                $this->session->set_flashdata('success', 'Data harga telur berhasil ditambahkan');
                redirect('harga_telur');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data');
                redirect('harga_telur/add');
            }
        }
    }
    
    public function edit($tanggal, $jenis)
    {
        $data["title"] = "Edit Harga Telur";
        $data["harga"] = $this->Harga_telur_model->getById($tanggal, $jenis);
        
        if (!$data["harga"]) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('harga_telur');
            return;
        }
        
        $this->form_validation->set_rules('harga_satuan_butir', 'Harga Satuan per Butir', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('harga_telur/edit', $data);
        } else {
            $update_data = [
                'Harga_Satuan_Butir' => $this->input->post('harga_satuan_butir')
            ];

            if ($this->Harga_telur_model->update($tanggal, $jenis, $update_data)) {
                $this->session->unset_userdata('error'); // Clear potential error
                $this->session->set_flashdata('success', 'Data harga telur berhasil diupdate');
                redirect('harga_telur');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data');
                redirect('harga_telur/edit/' . $tanggal . '/' . $jenis);
            }
        }
    }
    
    public function delete($tanggal, $jenis)
    {
        if ($this->Harga_telur_model->delete($tanggal, $jenis)) {
            $this->session->unset_userdata('error'); // Clear potential error
            $this->session->set_flashdata('success', 'Data harga telur berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data');
        }
        redirect('harga_telur');
    }
}
