<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Laporan_pl — Controller Laporan Laba-Rugi (Profit & Loss)
 *
 * Menyajikan laporan P&L dengan filter per bulan, per tahun, atau rentang tanggal.
 * URL: /laporan_pl
 */
class Laporan_pl extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_pl_model');
    }

    /**
     * Halaman utama laporan P&L.
     * Default: bulan berjalan.
     */
    public function index()
    {
        // Default: bulan berjalan
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');

        // Hitung tanggal awal dan akhir berdasarkan bulan/tahun
        $tgl_dari    = $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01';
        $tgl_sampai  = date('Y-m-t', strtotime($tgl_dari)); // hari terakhir bulan

        $pl = $this->Laporan_pl_model->getProfitLoss($tgl_dari, $tgl_sampai);
        $trend = $this->Laporan_pl_model->getTrendBulanan($tahun);
        $opex_breakdown = $this->Laporan_pl_model->getBiayaOperasionalPerKategori($tgl_dari, $tgl_sampai);
        $option_tahun = $this->Laporan_pl_model->getOptionTahun();
        $detail_grosir = $this->Laporan_pl_model->getDetailPenjualanGrosir($tgl_dari, $tgl_sampai);

        // Nama bulan
        $nama_bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni',
                       'Juli','Agustus','September','Oktober','November','Desember'];

        $data = [
            'title'          => 'Laporan Laba-Rugi',
            'pl'             => $pl,
            'trend'          => $trend,
            'opex_breakdown' => $opex_breakdown,
            'option_tahun'   => $option_tahun,
            'detail_grosir'  => $detail_grosir,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'tgl_dari'       => $tgl_dari,
            'tgl_sampai'     => $tgl_sampai,
            'label_periode'  => $nama_bulan[(int)$bulan] . ' ' . $tahun,
        ];

        $this->load->view('laporan_pl/index', $data);
    }

    /**
     * Laporan P&L berdasarkan rentang tanggal kustom.
     * URL: /laporan_pl/custom?tgl_dari=...&tgl_sampai=...
     */
    public function custom()
    {
        $tgl_dari   = $this->input->get('tgl_dari')   ?: date('Y-m-01');
        $tgl_sampai = $this->input->get('tgl_sampai') ?: date('Y-m-d');

        // Validasi sederhana
        if ($tgl_dari > $tgl_sampai) {
            $this->session->set_flashdata('error', 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
            redirect('laporan_pl');
        }

        $tahun = date('Y', strtotime($tgl_dari));

        $pl = $this->Laporan_pl_model->getProfitLoss($tgl_dari, $tgl_sampai);
        $trend = $this->Laporan_pl_model->getTrendBulanan($tahun);
        $opex_breakdown = $this->Laporan_pl_model->getBiayaOperasionalPerKategori($tgl_dari, $tgl_sampai);
        $option_tahun = $this->Laporan_pl_model->getOptionTahun();
        $detail_grosir = $this->Laporan_pl_model->getDetailPenjualanGrosir($tgl_dari, $tgl_sampai);

        $data = [
            'title'          => 'Laporan Laba-Rugi',
            'pl'             => $pl,
            'trend'          => $trend,
            'opex_breakdown' => $opex_breakdown,
            'option_tahun'   => $option_tahun,
            'detail_grosir'  => $detail_grosir,
            'bulan'          => date('m', strtotime($tgl_dari)),
            'tahun'          => $tahun,
            'tgl_dari'       => $tgl_dari,
            'tgl_sampai'     => $tgl_sampai,
            'label_periode'  => date('d M Y', strtotime($tgl_dari)) . ' s/d ' . date('d M Y', strtotime($tgl_sampai)),
        ];

        $this->load->view('laporan_pl/index', $data);
    }

    /**
     * AJAX endpoint: Kembalikan data trend P&L per tahun (untuk chart dinamis).
     */
    public function get_trend_ajax()
    {
        $tahun = (int)($this->input->get('tahun') ?: date('Y'));
        $trend = $this->Laporan_pl_model->getTrendBulanan($tahun);

        $labels = [];
        $pendapatan = [];
        $pengeluaran = [];
        $laba_rugi = [];

        $nama_bulan_singkat = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        // Isi semua 12 bulan dengan 0 sebagai default
        $map = [];
        foreach ($trend as $row) {
            $map[(int)$row->bulan] = $row;
        }
        for ($m = 1; $m <= 12; $m++) {
            $labels[]      = $nama_bulan_singkat[$m];
            $pendapatan[]  = isset($map[$m]) ? (float)$map[$m]->pendapatan  : 0;
            $pengeluaran[] = isset($map[$m]) ? (float)$map[$m]->pengeluaran : 0;
            $laba_rugi[]   = isset($map[$m]) ? (float)$map[$m]->laba_rugi   : 0;
        }

        header('Content-Type: application/json');
        echo json_encode(compact('labels', 'pendapatan', 'pengeluaran', 'laba_rugi'));
    }

    /**
     * Export laporan P&L ke PDF.
     * URL: /laporan_pl/cetak_pdf?tgl_dari=...&tgl_sampai=...
     */
    public function cetak_pdf()
    {
        $tgl_dari   = $this->input->get('tgl_dari')   ?: date('Y-m-01');
        $tgl_sampai = $this->input->get('tgl_sampai') ?: date('Y-m-d');

        $pl = $this->Laporan_pl_model->getProfitLoss($tgl_dari, $tgl_sampai);

        // Buat label periode
        $nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $bulan_dari = (int)date('m', strtotime($tgl_dari));
        $tahun_dari = date('Y', strtotime($tgl_dari));

        if ($tgl_dari === ($tahun_dari . '-' . str_pad($bulan_dari, 2, '0', STR_PAD_LEFT) . '-01')
            && $tgl_sampai === date('Y-m-t', strtotime($tgl_dari))) {
            $label_periode = $nama_bulan[$bulan_dari] . ' ' . $tahun_dari;
        } else {
            $label_periode = date('d M Y', strtotime($tgl_dari)) . ' s/d ' . date('d M Y', strtotime($tgl_sampai));
        }

        $data = [
            'pl'             => $pl,
            'tgl_dari'       => $tgl_dari,
            'tgl_sampai'     => $tgl_sampai,
            'label_periode'  => $label_periode,
        ];

        ob_start();
        $this->load->view('laporan_pl/print', $data);
        $html = ob_get_contents();
        ob_end_clean();

        require_once('./assets/html2pdf/html2pdf.class.php');
        $pdf = new HTML2PDF('P', 'A4', 'en');
        $pdf->pdf->SetDisplayMode('real');
        $pdf->WriteHTML($html);
        $pdf->Output('Laporan_Laba_Rugi.pdf', 'F');
        header("Content-type:application/pdf");
        echo file_get_contents('Laporan_Laba_Rugi.pdf');
    }
}
