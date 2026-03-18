-- =====================================================
-- Script untuk Insert Data Contoh Harga Telur
-- =====================================================

-- Hapus data lama jika ada (opsional)
-- DELETE FROM `tbl_harga_telur`;

-- Insert data harga telur untuk tanggal hari ini
INSERT INTO `tbl_harga_telur` 
(`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) 
VALUES
('2025-12-04', 'TB', 'Butir', 1500.00),
('2025-12-04', 'TM', 'Butir', 1400.00),
('2025-12-04', 'KS', 'Butir', 1300.00),
('2025-12-04', 'TE', 'Butir', 1600.00),
('2025-12-04', 'TR', 'Butir', 1000.00);

-- Insert data harga telur untuk tanggal kemarin (contoh historis)
INSERT INTO `tbl_harga_telur` 
(`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) 
VALUES
('2025-12-03', 'TB', 'Butir', 1450.00),
('2025-12-03', 'TM', 'Butir', 1350.00),
('2025-12-03', 'KS', 'Butir', 1250.00),
('2025-12-03', 'TE', 'Butir', 1550.00),
('2025-12-03', 'TR', 'Butir', 950.00);

-- Insert data harga telur untuk tanggal 2 hari lalu (contoh historis)
INSERT INTO `tbl_harga_telur` 
(`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) 
VALUES
('2025-12-02', 'TB', 'Butir', 1480.00),
('2025-12-02', 'TM', 'Butir', 1380.00),
('2025-12-02', 'KS', 'Butir', 1280.00),
('2025-12-02', 'TE', 'Butir', 1580.00),
('2025-12-02', 'TR', 'Butir', 980.00);

-- Verifikasi data yang sudah diinsert
SELECT * FROM `tbl_harga_telur` ORDER BY `Tanggal_Berlaku` DESC, `Jenis_Telur` ASC;
