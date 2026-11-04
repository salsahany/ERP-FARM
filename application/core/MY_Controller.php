<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Prevent browser caching to avoid flashdata reappearing on Back/Kembali navigation
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
        
        // Cek apakah user sudah login
        if ($this->session->userdata('status') != "MASUK") {
            redirect(base_url("otentikasi"));
        }

        // --- SISTEM RBAC (Role-Based Access Control) ---
        $controller = strtolower($this->router->fetch_class());
        $method = strtolower($this->router->fetch_method());
        $level = $this->session->userdata('level'); // '1' = Admin, '2' = Pegawai

        // 1. Controller Khusus Admin (Pegawai tidak boleh akses sama sekali)
        $admin_only_controllers = ['user', 'pegawai', 'gaji', 'kasbon', 'laporan_pl'];
        
        if (in_array($controller, $admin_only_controllers) && $level != '1') {
            show_error('Anda tidak memiliki akses ke modul ini (Khusus Admin).', 403, 'Akses Ditolak');
        }

        // 2. Controller Master Data (Pegawai HANYA boleh view, tidak boleh Create/Update/Delete)
        $master_data_controllers = ['kandang', 'ayam', 'supplier', 'pakan', 'vitamin', 'doc', 'harga_telur', 'stok_telur'];
        $write_methods = ['tambah', 'ubah', 'hapus', 'simpan', 'update', 'delete', 'add'];

        if (in_array($controller, $master_data_controllers) && $level != '1') {
            if (in_array($method, $write_methods)) {
                show_error('Anda tidak memiliki izin untuk menambah, mengubah, atau menghapus data master.', 403, 'Akses Ditolak');
            }
        }
        
        // 3. Controller Transaksi (Mencegah Hapus Data oleh Pegawai)
        // Transaksi umumnya boleh diinput oleh pegawai, tapi hapus data sebaiknya admin
        $transaction_controllers = ['telur', 'pakan_harian', 'pakan_masuk', 'vitamin_pakai', 'vitamin_masuk', 'ayam_masuk', 'ayam_mati', 'pengeluaran', 'penjualan_grosir', 'penjualan_eceran'];
        if (in_array($controller, $transaction_controllers) && $level != '1') {
            if (in_array($method, ['hapus', 'delete'])) {
                show_error('Pegawai tidak memiliki izin untuk menghapus data transaksi.', 403, 'Akses Ditolak');
            }
        }
    }
}
