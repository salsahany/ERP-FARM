RENAME TABLE `tbl_penjualan` TO `tbl_penjualan_old`;

CREATE TABLE IF NOT EXISTS `tbl_penjualan_eceran` (
  `id_eceran` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_penjualan` date NOT NULL,
  `total_rp` int(11) NOT NULL,
  `total_retak_rp` int(11) NOT NULL,
  PRIMARY KEY (`id_eceran`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `tbl_penjualan_grosir` (
  `id_grosir` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_penjualan` date NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `jenis_telur` enum('TB','TM','KS') NOT NULL,
  `jumlah_ikat` int(11) NOT NULL,
  `harga_per_butir` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  PRIMARY KEY (`id_grosir`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
