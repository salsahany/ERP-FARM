ALTER TABLE tbl_telur_harian2 ADD COLUMN telur_tm INT(11) DEFAULT 0 AFTER telur_sehat;
ALTER TABLE tbl_telur_harian2 ADD COLUMN telur_ks INT(11) DEFAULT 0 AFTER telur_tm;
ALTER TABLE tbl_penjualan_eceran ADD COLUMN total_tm_rp DOUBLE DEFAULT 0 AFTER total_rp;
ALTER TABLE tbl_penjualan_eceran ADD COLUMN total_ks_rp DOUBLE DEFAULT 0 AFTER total_tm_rp;
