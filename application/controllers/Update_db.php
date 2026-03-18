<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Update_db extends MY_Controller {

    public function index()
    {
        $this->load->database();
        
        // 1. Run the SQL file for Log Table
        $sql = file_get_contents(FCPATH . 'create_stok_table.sql');
        $statements = explode(';', $sql);
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $this->db->query($statement);
            }
        }
        echo "Log Table Update Checked.<br>";

        // 2. Check if tbl_telur exists (Master Stock Table)
        if (!$this->db->table_exists('tbl_telur')) {
            echo "tbl_telur DOES NOT exist. Creating...<br>";
            $this->db->query("
                CREATE TABLE `tbl_telur` (
                  `id_telur` int(11) NOT NULL AUTO_INCREMENT,
                  `jumlah` int(11) NOT NULL DEFAULT 0,
                  `berat` decimal(10,2) NOT NULL DEFAULT 0.00,
                  `tgl_update` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id_telur`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");
            // Insert initial row
            $this->db->query("INSERT INTO `tbl_telur` (`jumlah`, `berat`) VALUES (0, 0)");
            echo "tbl_telur created successfully.<br>";
        } else {
            echo "tbl_telur already exists.<br>";
        }
    }
}
