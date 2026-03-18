-- 1. Membuat tabel 'tbl_cabang'
CREATE TABLE IF NOT EXISTS tbl_cabang (
    id_cabang INT AUTO_INCREMENT PRIMARY KEY,
    nama_cabang VARCHAR(255) NOT NULL,
    alamat TEXT
) ENGINE=InnoDB;

-- 2. Menambahkan kolom 'id_cabang' dan Foreign Key ke tabel-tabel terkait

-- Tabel User
ALTER TABLE tbl_user 
ADD COLUMN id_cabang INT NULL AFTER id_user,
ADD CONSTRAINT fk_user_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Pegawai
ALTER TABLE tbl_pegawai 
ADD COLUMN id_cabang INT NULL AFTER id_pegawai,
ADD CONSTRAINT fk_pegawai_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Stok Harian (Dipetakan ke tbl_pakan_harian)
ALTER TABLE tbl_pakan_harian 
ADD COLUMN id_cabang INT NULL AFTER id_input,
ADD CONSTRAINT fk_pakan_harian_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Produksi (Dipetakan ke tbl_telur_harian2)
ALTER TABLE tbl_telur_harian2 
ADD COLUMN id_cabang INT NULL AFTER id_input,
ADD CONSTRAINT fk_telur_harian_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Penjualan (Utama)
ALTER TABLE tbl_penjualan 
ADD COLUMN id_cabang INT NULL,
ADD CONSTRAINT fk_penjualan_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Penjualan Eceran
ALTER TABLE tbl_penjualan_eceran 
ADD COLUMN id_cabang INT NULL AFTER id_eceran,
ADD CONSTRAINT fk_penjualan_eceran_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Penjualan Grosir
ALTER TABLE tbl_penjualan_grosir 
ADD COLUMN id_cabang INT NULL AFTER id_grosir,
ADD CONSTRAINT fk_penjualan_grosir_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Tabel Pengeluaran (Dipetakan ke tbl_pengeluaran_operasional)
ALTER TABLE tbl_pengeluaran_operasional 
ADD COLUMN id_cabang INT NULL,
ADD CONSTRAINT fk_pengeluaran_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Optional: Tabel Stok (Master Stok) - Disarankan untuk juga dibagi per cabang
-- Uncomment jika diperlukan
/*
ALTER TABLE tbl_stok 
ADD COLUMN id_cabang INT NULL AFTER id_stok,
ADD CONSTRAINT fk_stok_cabang 
FOREIGN KEY (id_cabang) REFERENCES tbl_cabang(id_cabang) 
ON DELETE CASCADE ON UPDATE CASCADE;
*/
