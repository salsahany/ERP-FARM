ALTER TABLE tbl_pengeluaran_operasional ADD COLUMN nama_barang VARCHAR(255) AFTER kategori;
ALTER TABLE tbl_pengeluaran_operasional ADD COLUMN qty INT DEFAULT 1 AFTER nama_barang;
ALTER TABLE tbl_pengeluaran_operasional ADD COLUMN harga_satuan DOUBLE DEFAULT 0 AFTER qty;
ALTER TABLE tbl_pengeluaran_operasional DROP COLUMN deskripsi;
