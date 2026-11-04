<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stok_telur extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Stok_telur_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        // TRIGGER SYNC SEQUENTIALLY (Catch up)
        $last_date = $this->Stok_telur_model->getLastLogDate();
        $max_date = $this->Stok_telur_model->getLatestTransactionDate();
        
        if (!$last_date) {
            // No logs yet? Start from the very first transaction ever recorded
            $first_date = $this->Stok_telur_model->getEarliestTransactionDate();
            $this->Stok_telur_model->recalculateStock($first_date);
        } else {
             // Catch up from last recorded date until Max Date
             $next_date = date('Y-m-d', strtotime($last_date . ' +1 day'));
             
             // Only sync if next_date is within reasonable range <= max_date
             if (strtotime($next_date) <= strtotime($max_date)) {
                 $this->Stok_telur_model->recalculateStock($next_date);
             }
             
             // EDGE CASE: If transactions updated in the past (before last_date) but logs exist?
             // The triggers in Add/Edit/Delete handle that. This is just "Opening App" catch-up.
        }

        $data["title"] = "Mutasi Stok Telur";
        $data["actor"] = "Stok Telur";
        $data["logs"] = $this->Stok_telur_model->getAll();
        $data["stok_cards"] = $this->Stok_telur_model->getLatestStockPerJenis();
        
        $this->load->view('stok_telur/list', $data);
    }
    
    // Feature to manually refresh a specific date if needed
    public function refresh($date = null) {
        if(!$date) $date = date('Y-m-d');
        $this->Stok_telur_model->syncDailyStock($date);
        redirect('stok_telur');
    }
}
