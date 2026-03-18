
-- Table structure for table `tbl_penjualan`
CREATE TABLE IF NOT EXISTS `tbl_penjualan` (
  `id_penjualan` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_penjualan` date NOT NULL,
  `jenis_penjualan` enum('Grosir','Eceran') NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `jumlah_kg` decimal(10,2) NOT NULL,
  `harga_per_kg` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  PRIMARY KEY (`id_penjualan`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Table structure for table `tbl_pengeluaran_operasional`
CREATE TABLE IF NOT EXISTS `tbl_pengeluaran_operasional` (
  `id_pengeluaran` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_pengeluaran` date NOT NULL,
  `kategori` enum('Gaji','Listrik','Obat','Vitamin','Pakan','Lainnya') NOT NULL,
  `deskripsi` text NOT NULL,
  `nominal` int(11) NOT NULL,
  `id_supplier` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id_pengeluaran`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Table structure for table `tbl_harga_telur`
CREATE TABLE IF NOT EXISTS `tbl_harga_telur` (
  `id_harga` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_update` date NOT NULL,
  `harga_grosir` int(11) NOT NULL,
  `harga_eceran` int(11) NOT NULL,
  PRIMARY KEY (`id_harga`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
