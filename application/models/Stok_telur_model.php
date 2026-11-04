<?php defined('BASEPATH') or exit('No direct script access allowed');

class Stok_telur_model extends CI_Model
{
    private $_table = "tbl_log_stok_telur";

    public function getAll($limit = 300)
    {
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('jenis_telur', 'ASC');
        $this->db->limit($limit);
        return $this->db->get($this->_table)->result();
    }

    // Get Last Stock before specific date
    public function getLastStock($date, $jenis)
    {
        $this->db->where('jenis_telur', $jenis);
        $this->db->where('tanggal <', $date);
        $this->db->order_by('tanggal', 'DESC');
        $this->db->limit(1);
        $row = $this->db->get($this->_table)->row();
        return $row ? $row->stok_akhir : 0;
    }

    public function getLastLogDate()
    {
        $this->db->select('MAX(tanggal) as last_date');
        $row = $this->db->get($this->_table)->row();
        return $row ? $row->last_date : null;
    }
    
    public function getEarliestTransactionDate() {
        $dates = [];
        // 1. Production
        $this->db->select_min('tgl_input');
        $r1 = $this->db->get('tbl_telur_harian2')->row();
        if($r1 && $r1->tgl_input) $dates[] = $r1->tgl_input;
        
        // 2. Grosir
        $this->db->select_min('tgl_penjualan');
        $r2 = $this->db->get('tbl_penjualan_grosir')->row();
        if($r2 && $r2->tgl_penjualan) $dates[] = $r2->tgl_penjualan;
        
        // 3. Eceran
        $this->db->select_min('tgl_penjualan');
        $r3 = $this->db->get('tbl_penjualan_eceran')->row();
        if($r3 && $r3->tgl_penjualan) $dates[] = $r3->tgl_penjualan;
        
        if(empty($dates)) return date('Y-m-d');
        return min($dates);
    }

    public function getLatestTransactionDate() {
        $dates = [];
        $dates[] = date('Y-m-d'); // Always include today
        
        // 1. Production
        $this->db->select_max('tgl_input');
        $r1 = $this->db->get('tbl_telur_harian2')->row();
        if($r1 && $r1->tgl_input) $dates[] = $r1->tgl_input;
        
        // 2. Grosir
        $this->db->select_max('tgl_penjualan');
        $r2 = $this->db->get('tbl_penjualan_grosir')->row();
        if($r2 && $r2->tgl_penjualan) $dates[] = $r2->tgl_penjualan;
        
        // 3. Eceran
        $this->db->select_max('tgl_penjualan');
        $r3 = $this->db->get('tbl_penjualan_eceran')->row();
        if($r3 && $r3->tgl_penjualan) $dates[] = $r3->tgl_penjualan;
        
        return max($dates);
    }
    
    // Trigger recalculation from a specific date until Max Date (Today or Future)
    public function recalculateStock($startDate)
    {
        $maxDate = $this->getLatestTransactionDate();
        $currentDate = $startDate;

        // Loop until we cover the max transaction date (even if future)
        while (strtotime($currentDate) <= strtotime($maxDate)) {
            $this->syncDailyStock($currentDate);
            $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        }
    }

    // Main logic to sync/calculate stock for a specific date
    public function syncDailyStock($date)
    {
        // 1. Get Stock Awal (From Last Recorded Stock)
        $stok_awal = [
            'TB' => 0, 'TM' => 0, 'KS' => 0, 'TR' => 0
        ];
        
        foreach (array_keys($stok_awal) as $jen) {
            $stok_awal[$jen] = $this->getLastStock($date, $jen);
        }

        // 2. Get Production (Masuk)
        $this->db->where('tgl_input', $date);
        $prod = $this->db->get('tbl_telur_harian2')->result();
        
        $masuk = [
            'TB' => 0, 'TM' => 0, 'KS' => 0, 'TR' => 0
        ];

        // RE-FETCHING to be precise on mapping from previous step 303 read
        foreach ($prod as $p) {
            $masuk['TB'] += $p->telur_sehat;
            $masuk['TM'] += $p->telur_tm;
            $masuk['KS'] += $p->telur_ks;
            $masuk['TR'] += $p->telur_cacat; 
        }

        // 3. Get Sales (Keluar)
        $keluar = [
            'TB' => 0, 'TM' => 0, 'KS' => 0, 'TR' => 0
        ];

        // A. Grosir
        $this->db->select('jenis_telur, SUM(jumlah_butir) as total_butir');
        $this->db->where('tgl_penjualan', $date);
        $this->db->group_by('jenis_telur');
        $grosir = $this->db->get('tbl_penjualan_grosir')->result();

        foreach ($grosir as $g) {
            $qty = $g->total_butir; 
            if (isset($keluar[$g->jenis_telur])) {
                $keluar[$g->jenis_telur] += $qty;
            }
        }

        // B. Eceran (Logic from previous step)
        $this->load->model('Harga_telur_model');
        
        $prices = ['TB' => 0, 'TM' => 0, 'KS' => 0, 'TR' => 0];
        $db_prices = $this->Harga_telur_model->getPriceByDate($date);
        foreach($db_prices as $pr) {
             if ($pr->Jenis_Telur == 'TB' || $pr->Jenis_Telur == 'TE') $prices['TB'] = $pr->Harga_Satuan_Butir;
             if ($pr->Jenis_Telur == 'TM') $prices['TM'] = $pr->Harga_Satuan_Butir;
             if ($pr->Jenis_Telur == 'KS') $prices['KS'] = $pr->Harga_Satuan_Butir;
             if ($pr->Jenis_Telur == 'TR') $prices['TR'] = $pr->Harga_Satuan_Butir;
        }

        // Fallbacks
        foreach (['TB', 'TM', 'KS', 'TR'] as $type) {
            if ($prices[$type] == 0) {
                 $search_type = ($type == 'TB') ? 'TE' : $type;
                 $latest = $this->Harga_telur_model->getLatestPriceByJenis($search_type);
                 if ($latest) $prices[$type] = $latest->Harga_Satuan_Butir;
            }
        }

        $this->db->select('SUM(total_rp) as total_tb, SUM(total_tm_rp) as total_tm, SUM(total_ks_rp) as total_ks, SUM(total_retak_rp) as total_tr');
        $this->db->where('tgl_penjualan', $date);
        $eceran = $this->db->get('tbl_penjualan_eceran')->row();

        if ($eceran) {
            foreach (['TB' => 'total_tb', 'TM' => 'total_tm', 'KS' => 'total_ks', 'TR' => 'total_tr'] as $type => $col) {
                if (isset($eceran->$col) && $eceran->$col > 0 && $prices[$type] > 0) {
                    $qty = floor($eceran->$col / $prices[$type]);
                    $keluar[$type] += $qty;
                }
            }
        }

        // 4. Save Logs
        foreach (['TB', 'TM', 'KS', 'TR'] as $jenis) {
            // Logic: Stok Awal (Yesterday) + Masuk - Keluar = Stok Akhir
            // Always save record if there's previous stock or activity, to maintain chain.
            // Especially important for running balance.
            
            $awal = $stok_awal[$jenis];
            $harian_masuk = $masuk[$jenis];
            $harian_keluar = $keluar[$jenis];
            
            // Only skip if absolutely empty history and no activity
            if ($awal == 0 && $harian_masuk == 0 && $harian_keluar == 0) continue;

            $this->saveLogItem($date, $jenis, $awal, $harian_masuk, $harian_keluar);
        }
    }

    private function saveLogItem($date, $jenis, $awal, $masuk, $keluar) {
        $akhir = $awal + $masuk - $keluar;
        
        // Check if exists
        $exists = $this->db->get_where($this->_table, ['tanggal' => $date, 'jenis_telur' => $jenis])->row();
        
        $data = [
            'tanggal' => $date,
            'jenis_telur' => $jenis,
            'stok_awal' => $awal,
            'produksi_harian' => $masuk,
            'penjualan_harian' => $keluar,
            'stok_akhir' => $akhir,
            'satuan' => 'Butir'
        ];

        if ($exists) {
            $this->db->where('id_stok', $exists->id_stok);
            $this->db->update($this->_table, $data);
        } else {
            $this->db->insert($this->_table, $data);
        }
    }

    /**
     * Get latest stock per egg type (for card visualization)
     */
    public function getLatestStockPerJenis()
    {
        $jenis_list = ['TB', 'TM', 'KS', 'TR'];
        $result = [];

        foreach ($jenis_list as $jenis) {
            $this->db->where('jenis_telur', $jenis);
            $this->db->order_by('tanggal', 'DESC');
            $this->db->limit(1);
            $row = $this->db->get($this->_table)->row();

            $result[$jenis] = (object)[
                'jenis_telur' => $jenis,
                'stok_akhir' => $row ? $row->stok_akhir : 0,
                'tanggal' => $row ? $row->tanggal : '-',
                'produksi_harian' => $row ? $row->produksi_harian : 0,
                'penjualan_harian' => $row ? $row->penjualan_harian : 0,
            ];
        }

        return $result;
    }
}
