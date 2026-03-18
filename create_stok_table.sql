CREATE TABLE IF NOT EXISTS `tbl_log_stok_telur` (
  `id_stok` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis_telur` varchar(50) NOT NULL,
  `stok_awal` int(11) NOT NULL DEFAULT 0,
  `produksi_harian` int(11) NOT NULL DEFAULT 0,
  `penjualan_harian` int(11) NOT NULL DEFAULT 0,
  `stok_akhir` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(20) NOT NULL DEFAULT 'Butir',
  PRIMARY KEY (`id_stok`),
  UNIQUE KEY `unique_daily_stock` (`tanggal`,`jenis_telur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
