<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Telur_model extends CI_Model
{
    private $_table = "tbl_telur_harian2";

  public $id_input;
    public $tgl_input;
    public $id_user;
    public $id_kandang;
    public $tgl_ci;
    public $umur;
    public $mati;
    public $populasi;
    public $telur_sehat;
    public $telur_cacat;
    public $telur_tm;
    public $telur_ks;
    public $telur_putih;
    public $kalkulasi_butir;
    public $berat_kg;
    public $total;
    public $persentase;
    public $fcr;
    public $obat;
    public $pakan;
    public $est_fi;
    public $mandi;

    public function rules()
    {
        return [

            ['field' => 'telur_sehat',
            'label' => 'Telur Sehat',
            'rules' => 'numeric'],

            ['field' => 'telur_cacat',
            'label' => 'Telur Cacat',
            'rules' => 'numeric'],      

            ['field' => 'telur_tm',
            'label' => 'Telur Medium',
            'rules' => 'numeric'],

            ['field' => 'telur_ks',
            'label' => 'Telur Kecil',
            'rules' => 'numeric'],

            ['field' => 'telur_putih',
            'label' => 'Telur Putih',
            'rules' => 'numeric'],

        ];
    }

    public function getRelation($limit = 100, $offset = 0)
    {
        $this->db->select('tbl_telur_harian2.*, tbl_user.nama, tbl_kandang.nama_kandang');
        $this->db->from('tbl_telur_harian2');
        $this->db->join('tbl_user', 'tbl_telur_harian2.id_user=tbl_user.id_user');
        $this->db->join('tbl_kandang', 'tbl_telur_harian2.id_kandang=tbl_kandang.id_kandang');
        $this->db->order_by('tbl_telur_harian2.tgl_input', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        $this->db->order_by('tgl_input', 'DESC');
        return $this->db->get($this->_table)->result();
    }
    
    public function getById($id)
    {
        return $this->db->get_where($this->_table, ["id_input" => $id])->row();
    }

    public function getKandang()
    {
            $query = $this->db->query("SELECT * FROM tbl_kandang");
            return $query->result();
    }

    public function updateTelur()
    {
        $post = $this->input->post();
        $this->db->set('berat', 'berat + ' . (float)$post['jumlah'], FALSE);
        $this->db->set('jumlah', 'jumlah + ' . (int)$post['telur_sehat'], FALSE);
        return $this->db->update('tbl_telur');
    }

    public function ubahStok()
    {
        $post = $this->input->post();
        $this->db->set('berat', 'GREATEST(0, berat - ' . (float)$post['fix_jml'] . ' + ' . (float)$post['berat_kg'] . ')', FALSE);
        $this->db->set('jumlah', 'GREATEST(0, jumlah - ' . (int)$post['fix_kalkulasi'] . ' + ' . (int)$post['kalkulasi_butir'] . ')', FALSE);
        return $this->db->update('tbl_telur');
    }

    public function simpan()
   {
    $post = $this->input->post();
    $this->id_input = uniqid();
    $this->tgl_input = $post["tgl_input"];
    $this->id_user = $post["id_user"];
    $this->id_kandang = $post["id_kandang"];
    $this->tgl_ci = $post["tgl_ci"];
    $this->umur = $post["umur"];
    $this->mati = $post["mati"];
    $this->populasi = $post["populasi"];
    $this->telur_sehat = htmlspecialchars($post["telur_sehat"], ENT_QUOTES);
    $this->telur_cacat = htmlspecialchars($post["telur_cacat"], ENT_QUOTES);
    $this->telur_tm = htmlspecialchars($post["telur_tm"], ENT_QUOTES);
    $this->telur_ks = htmlspecialchars($post["telur_ks"], ENT_QUOTES);
    $this->telur_putih = htmlspecialchars($post["telur_putih"], ENT_QUOTES);
    $this->kalkulasi_butir = $post["kalkulasi_butir"];
    $this->berat_kg = $post["berat_kg"];
    $this->pakan = $post["pakan"];
    $this->obat = $post["obat"];
    $this->est_fi = $post["est_fi"];
    $this->mandi = $post["mandi"];
    
    // KALKULASI KPI: HDP (Hen Day Production) & FCR (Feed Conversion Ratio)
    $this->total = $post["total"] ?? 0;
    
    // HDP = (Jumlah Telur / Populasi) * 100%
    $populasi_hidup = (int)$this->populasi;
    $jumlah_telur = (int)$this->kalkulasi_butir;
    if ($populasi_hidup > 0) {
        $this->persentase = round(($jumlah_telur / $populasi_hidup) * 100, 2);
    } else {
        $this->persentase = 0;
    }

    // FCR = Total Pakan (kg) / Total Berat Telur (kg)
    $pakan_kg = (float)$this->pakan;
    $berat_telur = (float)$this->berat_kg;
    if ($berat_telur > 0) {
        $this->fcr = round($pakan_kg / $berat_telur, 2);
    } else {
        $this->fcr = 0;
    }

    // Update Stock (tbl_telur)
    $this->db->set('berat', 'berat + ' . (float)$this->berat_kg, FALSE);
    $this->db->set('jumlah', 'jumlah + ' . (int)$this->kalkulasi_butir, FALSE);
    $this->db->update('tbl_telur');

    return $this->db->insert($this->_table, $this);
}

    public function update()
    {
    $post = $this->input->post();
    
    // Kalkulasi HDP & FCR saat edit
    $populasi_hidup = (int)$post["populasi"];
    $jumlah_telur = (int)$post["kalkulasi_butir"];
    $persentase = ($populasi_hidup > 0) ? round(($jumlah_telur / $populasi_hidup) * 100, 2) : 0;
    
    $pakan_kg = (float)$post["pakan"];
    $berat_telur = (float)$post["berat_kg"];
    $fcr = ($berat_telur > 0) ? round($pakan_kg / $berat_telur, 2) : 0;

    // Siapkan semua data dari form untuk diupdate
    $data = [
        'tgl_input'       => $post["tgl_input"],
        'id_user'         => $post["id_user"],
        'id_kandang'      => $post["id_kandang"],
        'tgl_ci'          => $post["tgl_ci"],
        'umur'            => $post["umur"],
        'mati'            => $post["mati"],
        'populasi'        => $post["populasi"],
        'telur_sehat'     => htmlspecialchars($post["telur_sehat"], ENT_QUOTES),
        'telur_cacat'     => htmlspecialchars($post["telur_cacat"], ENT_QUOTES),
        'telur_tm'        => htmlspecialchars($post["telur_tm"], ENT_QUOTES),
        'telur_ks'        => htmlspecialchars($post["telur_ks"], ENT_QUOTES),
        'telur_putih'     => htmlspecialchars($post["telur_putih"], ENT_QUOTES),
        'kalkulasi_butir' => $jumlah_telur,
        'berat_kg'        => $berat_telur,
        'persentase'      => $persentase,
        'fcr'             => $fcr,
        'pakan'           => $pakan_kg,
        'obat'            => $post["obat"],
        'est_fi'          => $post["est_fi"],
        'mandi'           => $post["mandi"],
    ];

    // Tentukan baris mana yang akan diupdate berdasarkan id_input
    $this->db->where('id_input', $post['id_input']);
    return $this->db->update($this->_table, $data);
}

    public function delete($id)
    {
        return $this->db->delete($this->_table, array("id_input" => $id));
    }
    
    //Menghitung total semua telur dari semua kandang pada tanggal tertentu.
    //Menggunakan kolom 'kalkulasi_butir' (sesuai form Anda)

    public function getTotalTelurByDate($tanggal)
    {
        $this->db->select_sum('kalkulasi_butir', 'total_telur_hari_ini');
        $this->db->from($this->_table); // Menggunakan variabel _table
        $this->db->where('DATE(tgl_input)', $tanggal);
        
        $result = $this->db->get()->row();
        
        // Jika tidak ada data, kembalikan 0
        if (empty($result->total_telur_hari_ini)) {
            return 0;
        }
        
        return $result->total_telur_hari_ini;
    }

    // Laporan Model
    
    public function view_by_date($date){
        $this->db->select('*');
        $this->db->from('tbl_telur_harian2'); 
        $this->db->join('tbl_user', 'tbl_user.id_user=tbl_telur_harian2.id_user');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_telur_harian2.id_kandang');
        $this->db->where('DATE(tgl_input)', date('Y-m-d', strtotime($date))); // Tambahkan where tanggal nya
            
        return $this->db->get()->result();// Tampilkan data tbl_telur_harian2 sesuai tanggal yang diinput oleh user pada filter
      }
        
      public function view_by_month($month, $year){
        $this->db->select('*');
        $this->db->from('tbl_telur_harian2'); 
        $this->db->join('tbl_user', 'tbl_user.id_user=tbl_telur_harian2.id_user');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_telur_harian2.id_kandang');
        $this->db->where('MONTH(tgl_input)', $month); // Tambahkan where bulan
        $this->db->where('YEAR(tgl_input)', $year); // Tambahkan where tahun
            
        return $this->db->get()->result(); // Tampilkan data tbl_telur_harian2 sesuai bulan dan tahun yang diinput oleh user pada filter
      }
        
      public function view_by_year($year){
        $this->db->select('*');
        $this->db->from('tbl_telur_harian2'); 
        $this->db->join('tbl_user', 'tbl_user.id_user=tbl_telur_harian2.id_user');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_telur_harian2.id_kandang');
        $this->db->where('YEAR(tgl_input)', $year); // Tambahkan where tahun
            
        return $this->db->get()->result(); // Tampilkan data tbl_telur_harian2 sesuai tahun yang diinput oleh user pada filter
      }
        
      public function view_by_interval($tgl_awal, $tgl_akhir){
        $this->db->select('*');
        $this->db->from('tbl_telur_harian2'); 
        $this->db->join('tbl_user', 'tbl_user.id_user=tbl_telur_harian2.id_user');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_telur_harian2.id_kandang');
        $CI = get_instance();
        $CI->db->where("DATE(tgl_input) BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        // $this->db->where('YEAR(tgl_input) BETWEEN', $tgl_awal AND $tgl_akhir);
            
        return $this->db->get()->result(); // Tampilkan data tbl_telur_harian2 sesuai tahun yang diinput oleh user pada filter
      }
        
      public function view_all(){
        $this->db->select('*');
        $this->db->from('tbl_telur_harian2'); 
        $this->db->join('tbl_user', 'tbl_user.id_user=tbl_telur_harian2.id_user');
        $this->db->join('tbl_kandang', 'tbl_kandang.id_kandang=tbl_telur_harian2.id_kandang');
        $this->db->order_by('tgl_input', 'DESC');
        $this->db->limit(100);
        return $this->db->get()->result(); // Tampilkan (max 100) semua data tbl_telur_harian2
      }
        
        public function option_tahun(){
            $this->db->select('YEAR(tgl_input) AS tahun'); // Ambil Tahun dari field tgl_input
            $this->db->from('tbl_telur_harian2'); // select ke tabel tbl_telur_harian2
            $this->db->order_by('YEAR(tgl_input)'); // Urutkan berdasarkan tahun secara Ascending (ASC)
            $this->db->group_by('YEAR(tgl_input)'); // Group berdasarkan tahun pada field tgl_input
            
            return $this->db->get()->result(); // Ambil data pada tabel tbl_telur_harian2 sesuai kondisi diatas
        }
}