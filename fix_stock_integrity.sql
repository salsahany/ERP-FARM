-- ============================================================================
-- Fix Stock Integrity Migration
-- ============================================================================
-- TUJUAN: Memperbaiki data stok negatif yang sudah rusak dan menambahkan 
--         constraint CHECK agar stok negatif tidak bisa terjadi lagi.
-- TARGET: MariaDB 10.4+ (mendukung CHECK constraint)
-- CATATAN: Jalankan file ini SATU KALI setelah semua perubahan kode selesai.
--          BACKUP DATABASE TERLEBIH DAHULU sebelum menjalankan migration ini!
-- ============================================================================

-- ============================================================================
-- FASE 1: Perbaiki data negatif yang sudah terlanjur masuk
-- ============================================================================

-- Stok Pakan (tbl_pakan.stok)
UPDATE tbl_pakan SET stok = 0 WHERE stok < 0;

-- Stok Vitamin (tbl_vitamin.stok)
UPDATE tbl_vitamin SET stok = 0 WHERE stok < 0;

-- Jumlah Ayam per Kandang (tbl_kandang.jml_ayam)
UPDATE tbl_kandang SET jml_ayam = 0 WHERE jml_ayam < 0;

-- Jumlah Ayam Master (tbl_ayam.jumlah)
UPDATE tbl_ayam SET jumlah = 0 WHERE jumlah < 0;

-- Jumlah & Berat Telur (tbl_telur)
UPDATE tbl_telur SET jumlah = 0 WHERE jumlah < 0;
UPDATE tbl_telur SET berat = 0 WHERE berat < 0;

-- Log Stok Telur (tbl_log_stok_telur)
UPDATE tbl_log_stok_telur SET stok_awal = 0 WHERE stok_awal < 0;
UPDATE tbl_log_stok_telur SET stok_akhir = 0 WHERE stok_akhir < 0;

-- ============================================================================
-- FASE 2: Tambahkan CHECK Constraint untuk mencegah stok negatif di masa depan
-- ============================================================================
-- MariaDB 10.4 mendukung CHECK constraint yang enforced.

ALTER TABLE tbl_pakan ADD CONSTRAINT chk_stok_pakan CHECK (stok >= 0);
ALTER TABLE tbl_vitamin ADD CONSTRAINT chk_stok_vitamin CHECK (stok >= 0);
ALTER TABLE tbl_kandang ADD CONSTRAINT chk_jml_ayam CHECK (jml_ayam >= 0);
ALTER TABLE tbl_ayam ADD CONSTRAINT chk_jumlah_ayam CHECK (jumlah >= 0);
ALTER TABLE tbl_telur ADD CONSTRAINT chk_jumlah_telur CHECK (jumlah >= 0);
ALTER TABLE tbl_telur ADD CONSTRAINT chk_berat_telur CHECK (berat >= 0);

-- ============================================================================
-- FASE 3: Verifikasi
-- ============================================================================

SELECT TABLE_NAME, CONSTRAINT_NAME, CHECK_CLAUSE 
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS 
WHERE CONSTRAINT_SCHEMA = DATABASE()
ORDER BY TABLE_NAME;

-- Verifikasi tidak ada lagi data negatif
SELECT 'tbl_pakan' AS tabel, COUNT(*) AS jumlah_negatif FROM tbl_pakan WHERE stok < 0
UNION ALL
SELECT 'tbl_vitamin', COUNT(*) FROM tbl_vitamin WHERE stok < 0
UNION ALL
SELECT 'tbl_kandang', COUNT(*) FROM tbl_kandang WHERE jml_ayam < 0
UNION ALL
SELECT 'tbl_ayam', COUNT(*) FROM tbl_ayam WHERE jumlah < 0
UNION ALL
SELECT 'tbl_telur', COUNT(*) FROM tbl_telur WHERE jumlah < 0;
