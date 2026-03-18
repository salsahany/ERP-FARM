<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Cek apakah user sudah login
        // Kita cek session 'status' yang diset di Otentikasi.php
        if ($this->session->userdata('status') != "MASUK") {
            redirect(base_url("otentikasi"));
        }
    }
}
