<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Gaji extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array("Gaji_model", "Pegawai_model"));
    }

    public function index()
    {
        $data["title"] = "Penggajian Karyawan Mingguan";
        $data["actor"] = "Admin";
        
        // Define "This Week" range for status check
        // Assuming Monday to Sunday or simple 7 days. Let's use Monday-Sunday of current week.
        $monday = strtotime('last monday', strtotime('tomorrow'));
        $sunday = strtotime('next sunday', $monday);
        $start_date = date('Y-m-d 00:00:00', $monday);
        $end_date = date('Y-m-d 23:59:59', $sunday);
        
        // Fetch employees
        $pegawai_list = $this->Gaji_model->getAllPegawaiWithKasbon();
        
        foreach ($pegawai_list as $p) {
            $p->gaji_pokok_display = $p->gaji_pokok_mingguan;
            $p->total_kasbon_display = $p->total_kasbon;
            $p->gaji_bersih_display = $p->gaji_pokok_mingguan - $p->total_kasbon;
            
            // Check status
            $status_data = $this->Gaji_model->checkStatusGaji($p->id_pegawai, $start_date, $end_date);
            if ($status_data) {
                $p->status_bayar = 'sudah';
                $p->tanggal_bayar = $status_data->tanggal_bayar;
            } else {
                $p->status_bayar = 'belum';
                $p->tanggal_bayar = null;
            }
        }

        $data["data_gaji"] = $pegawai_list;

        if($this->session->userdata('level')=='2'){
            echo "Anda tidak boleh mengakses halaman ini!";
            echo "<br>";
            echo "<button onclick='javascript:history.go(-1)'>Kembali</button>";
        }else{
            $this->load->view('gaji/list', $data);
        }
    }

    public function laporan()
    {
        $data["title"] = "Laporan Penggajian Karyawan";
        $data["actor"] = "Admin";

        $filter = $this->input->get('filter');
        $tanggal = $this->input->get('tanggal');
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');
        $tgl_awal = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');

        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        $ket = 'Data Laporan Hari Ini';
        $url_cetak = base_url('gaji/cetak'); // Placeholder for PDF printing

        if (isset($filter)) {
            if ($filter == '1') { // Per Tanggal
                $start_date = $tanggal;
                $end_date = $tanggal;
                $ket = 'Data Laporan Tanggal ' . date('d-m-Y', strtotime($tanggal));
                $url_cetak = base_url('gaji/cetak?filter=1&tanggal=' . $tanggal);
            } elseif ($filter == '2') { // Per Bulan
                $start_date = $tahun . '-' . $bulan . '-01';
                $end_date = date("Y-m-t", strtotime($start_date));
                $ket = 'Data Laporan Bulan ' . $bulan . ' Tahun ' . $tahun;
                $url_cetak = base_url('gaji/cetak?filter=2&bulan=' . $bulan . '&tahun=' . $tahun);
            } elseif ($filter == '3') { // Per Tahun
                $start_date = $tahun . '-01-01';
                $end_date = $tahun . '-12-31';
                $ket = 'Data Laporan Tahun ' . $tahun;
                $url_cetak = base_url('gaji/cetak?filter=3&tahun=' . $tahun);
            } elseif ($filter == '4') { // Interval
                $start_date = $tgl_awal;
                $end_date = $tgl_akhir;
                $ket = 'Data Laporan Tanggal ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir));
                $url_cetak = base_url('gaji/cetak?filter=4&tgl_awal=' . $tgl_awal . '&tgl_akhir=' . $tgl_akhir);
            }
        } else {
            // Default current week (Monday to Sunday)
            $monday = strtotime('last monday', strtotime('tomorrow'));
            $sunday = strtotime('next sunday', $monday);
            $start_date = date('Y-m-d', $monday);
            $end_date = date('Y-m-d', $sunday);
            $ket = 'Data Laporan Minggu Ini (' . date('d-m-Y', $monday) . ' s/d ' . date('d-m-Y', $sunday) . ')';
             $url_cetak = base_url('gaji/cetak');
        }

        // Generate years (e.g., last 5 years)
        $option_tahun = [];
        for($i = date('Y'); $i >= date('Y')-5; $i--){
            $option_tahun[] = (object)['tahun' => $i];
        }

        // Append 00:00:00 / 23:59:59 for logic
        $data["laporan"] = $this->Gaji_model->getLaporan($start_date . ' 00:00:00', $end_date . ' 23:59:59');
        $data['option_tahun'] = $option_tahun;
        $data['ket'] = $ket;
        $data['url_cetak'] = $url_cetak;
        
        $this->load->view('gaji/laporan', $data);
    }

    public function bayar($id_pegawai)
    {
        if (!isset($id_pegawai)) show_404();

        // 1. Get Employee Data
        $pegawai = $this->Gaji_model->getPegawaiById($id_pegawai);
        if (!$pegawai) show_404();

        // 2. Get Total Kasbon (Unpaid)
        $total_kasbon = $this->Gaji_model->getTotalKasbonBelumLunas($id_pegawai);

        // 3. Calculate Logic
        $gaji_pokok = $pegawai->gaji_pokok_mingguan;
        $gaji_bersih = $gaji_pokok - $total_kasbon;
        $tanggal_bayar = date('Y-m-d H:i:s');
        $periode_tanggal = date('Y-m-d'); // Using current date as period identifier

        // 4. Prepare History Data
        $data_history = array(
            'id_pegawai' => $id_pegawai,
            'periode_tanggal' => $periode_tanggal,
            'gaji_pokok' => $gaji_pokok,
            'total_kasbon' => $total_kasbon,
            'gaji_bersih' => $gaji_bersih,
            'tanggal_bayar' => $tanggal_bayar
        );

        // 5. Execute Transaction (Save History & Update Kasbon)
        $result = $this->Gaji_model->bayarGaji($id_pegawai, $data_history);

        if ($result) {
            $this->session->set_flashdata('success', 'Gaji berhasil dibayarkan dan kasbon telah dipotong!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses pembayaran gaji.');
        }

        redirect(site_url('gaji'));
    }

    public function simpan_data_pegawai()
    {
        $id_pegawai = $this->input->post('id_pegawai');
        $jabatan = $this->input->post('jabatan');
        $gaji_pokok = $this->input->post('gaji_pokok_mingguan');

        if ($id_pegawai) {
            $data = array(
                'jabatan' => $jabatan,
                'gaji_pokok_mingguan' => $gaji_pokok
            );
            
            $this->db->where('id_pegawai', $id_pegawai);
            $this->db->update('tbl_pegawai', $data);
            
            $this->session->set_flashdata('success', 'Data gaji pegawai berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data.');
        }
        
        redirect('gaji');
    }
    public function cetak()
    {
        $filter = $this->input->get('filter');
        $tanggal = $this->input->get('tanggal');
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');
        $tgl_awal = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');

        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        $ket = 'Data Laporan Hari Ini';

        if (isset($filter)) {
            if ($filter == '1') { // Per Tanggal
                $start_date = $tanggal;
                $end_date = $tanggal;
                $ket = 'Data Laporan Tanggal ' . date('d-m-Y', strtotime($tanggal));
            } elseif ($filter == '2') { // Per Bulan
                $start_date = $tahun . '-' . $bulan . '-01';
                $end_date = date("Y-m-t", strtotime($start_date));
                $ket = 'Data Laporan Bulan ' . $bulan . ' Tahun ' . $tahun;
            } elseif ($filter == '3') { // Per Tahun
                $start_date = $tahun . '-01-01';
                $end_date = $tahun . '-12-31';
                $ket = 'Data Laporan Tahun ' . $tahun;
            } elseif ($filter == '4') { // Interval
                $start_date = $tgl_awal;
                $end_date = $tgl_akhir;
                $ket = 'Data Laporan Tanggal ' . date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir));
            }
        } else {
            // Default current week (Monday to Sunday)
            $monday = strtotime('last monday', strtotime('tomorrow'));
            $sunday = strtotime('next sunday', $monday);
            $start_date = date('Y-m-d', $monday);
            $end_date = date('Y-m-d', $sunday);
            $ket = 'Data Laporan Minggu Ini (' . date('d-m-Y', $monday) . ' s/d ' . date('d-m-Y', $sunday) . ')';
        }

        $data["laporan"] = $this->Gaji_model->getLaporan($start_date . ' 00:00:00', $end_date . ' 23:59:59');
        $data['ket'] = $ket;

        ob_start();
        $this->load->view('gaji/print', $data);
        $html = ob_get_clean();

        require_once('./assets/html2pdf/html2pdf.class.php');
        try {
            $pdf = new HTML2PDF('L', 'A4', 'en');
            $pdf->WriteHTML($html);
            $pdf->Output('Laporan_Penggajian.pdf', 'I');
        } catch (HTML2PDF_exception $e) {
            echo $e;
        }
    }
}
