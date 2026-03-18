-- ============================================
-- OPTIMASI INDEX - SISTEM PETERNAKAN WAFIQ
-- Target: Mempercepat Query Utama
-- Tanggal: 2025-12-07
-- ============================================

USE db_peternakan;

-- ===== TABEL PENJUALAN GROSIR =====
-- Index untuk ORDER BY tgl_penjualan DESC dan WHERE jenis_telur
ALTER TABLE `tbl_penjualan_grosir` 
    ADD INDEX `idx_tgl_penjualan` (`tgl_penjualan` DESC),
    ADD INDEX `idx_jenis_telur` (`jenis_telur`),
    ADD INDEX `idx_tgl_jenis` (`tgl_penjualan` DESC, `jenis_telur`);

-- ===== TABEL PENJUALAN ECERAN =====
-- Index untuk ORDER BY tgl_penjualan DESC
ALTER TABLE `tbl_penjualan_eceran` 
    ADD INDEX `idx_tgl_penjualan` (`tgl_penjualan` DESC);

-- ===== TABEL HARGA TELUR =====
-- Sudah ada PRIMARY KEY (Tanggal_Berlaku, Jenis_Telur) ✓
-- Sudah ada index idx_tanggal ✓
-- Tambahkan composite index untuk query getLatestPriceByJenis
ALTER TABLE `tbl_harga_telur` 
    ADD INDEX `idx_jenis_tanggal` (`Jenis_Telur`, `Tanggal_Berlaku` DESC);

-- ===== TABEL PENGELUARAN OPERASIONAL =====
-- Index untuk ORDER BY tanggal dan GROUP BY kategori
ALTER TABLE `tbl_pengeluaran_operasional` 
    ADD INDEX `idx_tgl_pengeluaran` (`tgl_pengeluaran` DESC),
    ADD INDEX `idx_kategori` (`kategori`),
    ADD INDEX `idx_tgl_kategori` (`tgl_pengeluaran` DESC, `kategori`);

-- ===== TABEL TELUR HARIAN (untuk Dashboard Chart) =====
-- Index untuk ORDER BY tgl_input dan filter by kandang
ALTER TABLE `tbl_telur_harian2` 
    ADD INDEX `idx_tgl_input` (`tgl_input` DESC),
    ADD INDEX `idx_kandang_tgl` (`id_kandang`, `tgl_input` DESC);

-- ===== TABEL AYAM MATI (untuk Chart) =====
ALTER TABLE `tbl_ayam_mati` 
    ADD INDEX `idx_tgl_mati` (`tgl_mati` DESC);

-- ===== TABEL AYAM MASUK (untuk Chart) =====
ALTER TABLE `tbl_ayam_masuk` 
    ADD INDEX `idx_tgl_masuk` (`tgl_masuk` DESC);

-- ===== TABEL PAKAN MASUK (untuk Chart) =====
ALTER TABLE `tbl_pakan_masuk` 
    ADD INDEX `idx_tgl_masuk` (`tgl_masuk` DESC);

-- ===== TABEL PAKAN HARIAN (GROUP BY tgl_input) =====
ALTER TABLE `tbl_pakan_harian` 
    ADD INDEX `idx_tgl_input` (`tgl_input` DESC);

-- ===== TABEL PAKAN (untuk Aggregation) =====
ALTER TABLE `tbl_pakan` 
    ADD INDEX `idx_tgl_update` (`tgl_update` DESC);

-- ===== TABEL VITAMIN (untuk Aggregation) =====
ALTER TABLE `tbl_vitamin` 
    ADD INDEX `idx_tgl_update` (`tgl_update` DESC);

-- ===== TABEL KANDANG (untuk SUM) =====
ALTER TABLE `tbl_kandang` 
    ADD INDEX `idx_tgl_update` (`tgl_update` DESC);


-- ============================================
-- ANALYZE TABLES - Optimize table statistics
-- ============================================
ANALYZE TABLE tbl_penjualan_grosir;
ANALYZE TABLE tbl_penjualan_eceran;
ANALYZE TABLE tbl_harga_telur;
ANALYZE TABLE tbl_pengeluaran_operasional;
ANALYZE TABLE tbl_telur_harian2;
ANALYZE TABLE tbl_ayam_mati;
ANALYZE TABLE tbl_ayam_masuk;
ANALYZE TABLE tbl_pakan_masuk;
ANALYZE TABLE tbl_pakan_harian;
ANALYZE TABLE tbl_pakan;
ANALYZE TABLE tbl_vitamin;
ANALYZE TABLE tbl_kandang;


-- ============================================
-- VERIFY INDEXES - Cek index yang berhasil dibuat
-- ============================================
SHOW INDEX FROM tbl_penjualan_grosir;
SHOW INDEX FROM tbl_penjualan_eceran;
SHOW INDEX FROM tbl_harga_telur;
SHOW INDEX FROM tbl_pengeluaran_operasional;
SHOW INDEX FROM tbl_telur_harian2;
SHOW INDEX FROM tbl_ayam_mati;
SHOW INDEX FROM tbl_ayam_masuk;
SHOW INDEX FROM tbl_pakan_masuk;
SHOW INDEX FROM tbl_pakan_harian;


-- ============================================
-- CATATAN PENTING
-- ============================================
-- 1. Jalankan file ini via phpMyAdmin atau MySQL command line
-- 2. Backup database terlebih dahulu sebelum menjalankan
-- 3. Index akan mempercepat SELECT/WHERE/ORDER BY tapi sedikit memperlambat INSERT/UPDATE
-- 4. Untuk tabel transaksional dengan banyak INSERT (seperti penjualan), 
--    trade-off ini worth it karena READ >> WRITE
-- 5. Monitor slow query log setelah implementasi

-- ============================================
-- ROLLBACK (jika ada masalah)
-- ============================================
/*
ALTER TABLE tbl_penjualan_grosir DROP INDEX idx_tgl_penjualan;
ALTER TABLE tbl_penjualan_grosir DROP INDEX idx_jenis_telur;
ALTER TABLE tbl_penjualan_grosir DROP INDEX idx_tgl_jenis;
ALTER TABLE tbl_penjualan_eceran DROP INDEX idx_tgl_penjualan;
ALTER TABLE tbl_harga_telur DROP INDEX idx_jenis_tanggal;
ALTER TABLE tbl_pengeluaran_operasional DROP INDEX idx_tgl_pengeluaran;
ALTER TABLE tbl_pengeluaran_operasional DROP INDEX idx_kategori;
ALTER TABLE tbl_pengeluaran_operasional DROP INDEX idx_tgl_kategori;
ALTER TABLE tbl_telur_harian2 DROP INDEX idx_tgl_input;
ALTER TABLE tbl_telur_harian2 DROP INDEX idx_kandang_tgl;
ALTER TABLE tbl_ayam_mati DROP INDEX idx_tgl_mati;
ALTER TABLE tbl_ayam_masuk DROP INDEX idx_tgl_masuk;
ALTER TABLE tbl_pakan_masuk DROP INDEX idx_tgl_masuk;
ALTER TABLE tbl_pakan_harian DROP INDEX idx_tgl_input;
ALTER TABLE tbl_pakan DROP INDEX idx_tgl_update;
ALTER TABLE tbl_vitamin DROP INDEX idx_tgl_update;
ALTER TABLE tbl_kandang DROP INDEX idx_tgl_update;
*/
