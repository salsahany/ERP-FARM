<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Laporan_pl_model — Laporan Laba-Rugi (Profit & Loss) Real-time
 *
 * Mengagregasi semua sumber pendapatan dan pengeluaran untuk menghasilkan
 * laporan P&L per periode. Semua query menggunakan CI Query Builder
 * untuk keamanan dan kemudahan maintenance.
 */
class Laporan_pl_model extends CI_Model
{
    // =========================================================================
    // PENDAPATAN (Revenue)
    // =========================================================================

    /**
     * Total penjualan grosir dalam periode tertentu.
     */
    public function getPenjualanGrosir($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('total_harga', 'total');
        $this->db->where('tgl_penjualan >=', $tgl_dari);
        $this->db->where('tgl_penjualan <=', $tgl_sampai);
        $result = $this->db->get('tbl_penjualan_grosir')->row();
        return $result ? (float)$result->total : 0;
    }

    /**
     * Detail transaksi penjualan grosir per periode (untuk tabel rincian).
     */
    public function getDetailPenjualanGrosir($tgl_dari, $tgl_sampai)
    {
        $this->db->select('tgl_penjualan, nama_pembeli, jenis_telur, jumlah_butir, harga_per_butir, total_harga');
        $this->db->where('tgl_penjualan >=', $tgl_dari);
        $this->db->where('tgl_penjualan <=', $tgl_sampai);
        $this->db->order_by('tgl_penjualan', 'DESC');
        return $this->db->get('tbl_penjualan_grosir')->result();
    }

    /**
     * Total penjualan eceran dalam periode tertentu.
     */
    public function getPenjualanEceran($tgl_dari, $tgl_sampai)
    {
        $this->db->select('SUM(total_rp + COALESCE(total_retak_rp,0) + COALESCE(total_tm_rp,0) + COALESCE(total_ks_rp,0)) AS total', FALSE);
        $this->db->where('tgl_penjualan >=', $tgl_dari);
        $this->db->where('tgl_penjualan <=', $tgl_sampai);
        $result = $this->db->get('tbl_penjualan_eceran')->row();
        return $result ? (float)$result->total : 0;
    }

    // =========================================================================
    // PENGELUARAN (Expenses)
    // =========================================================================

    /**
     * Total pembelian pakan dalam periode tertentu.
     */
    public function getBiayaPakan($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('total_harga', 'total');
        $this->db->where('tgl_masuk >=', $tgl_dari);
        $this->db->where('tgl_masuk <=', $tgl_sampai);
        $result = $this->db->get('tbl_pakan_masuk')->row();
        return $result ? (float)$result->total : 0;
    }

    /**
     * Total pembelian vitamin/obat dalam periode tertentu.
     */
    public function getBiayaVitamin($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('total_harga', 'total');
        $this->db->where('tgl_masuk >=', $tgl_dari);
        $this->db->where('tgl_masuk <=', $tgl_sampai);
        $result = $this->db->get('tbl_vitamin_masuk')->row();
        return $result ? (float)$result->total : 0;
    }

    /**
     * Total pembelian/pengadaan ayam (DOC) dalam periode tertentu.
     */
    public function getBiayaAyam($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('total_harga', 'total');
        $this->db->where('tgl_masuk >=', $tgl_dari);
        $this->db->where('tgl_masuk <=', $tgl_sampai);
        $result = $this->db->get('tbl_ayam_masuk')->row();
        return $result ? (float)$result->total : 0;
    }

    /**
     * Total pengeluaran operasional (listrik, dll) dalam periode tertentu.
     */
    public function getBiayaOperasional($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('nominal', 'total');
        $this->db->where('tgl_pengeluaran >=', $tgl_dari);
        $this->db->where('tgl_pengeluaran <=', $tgl_sampai);
        $result = $this->db->get('tbl_pengeluaran_operasional')->row();
        return $result ? (float)$result->total : 0;
    }

    /**
     * Rincian pengeluaran operasional per kategori (untuk donut chart).
     */
    public function getBiayaOperasionalPerKategori($tgl_dari, $tgl_sampai)
    {
        $this->db->select('kategori, SUM(nominal) as total');
        $this->db->where('tgl_pengeluaran >=', $tgl_dari);
        $this->db->where('tgl_pengeluaran <=', $tgl_sampai);
        $this->db->group_by('kategori');
        $this->db->order_by('total', 'DESC');
        return $this->db->get('tbl_pengeluaran_operasional')->result();
    }

    /**
     * Total gaji yang dibayarkan dalam periode tertentu.
     */
    public function getBiayaGaji($tgl_dari, $tgl_sampai)
    {
        $this->db->select_sum('gaji_bersih', 'total');
        $this->db->where('tanggal_bayar >=', $tgl_dari);
        $this->db->where('tanggal_bayar <=', $tgl_sampai);
        $result = $this->db->get('tbl_gaji_history')->row();
        return $result ? (float)$result->total : 0;
    }

    // =========================================================================
    // AGREGASI UTAMA
    // =========================================================================

    /**
     * Method utama: Hitung seluruh P&L untuk satu periode.
     * Return array lengkap dengan breakdown detail.
     *
     * @param string $tgl_dari  Format: Y-m-d
     * @param string $tgl_sampai Format: Y-m-d
     * @return array
     */
    public function getProfitLoss($tgl_dari, $tgl_sampai)
    {
        // --- PENDAPATAN ---
        $grosir  = $this->getPenjualanGrosir($tgl_dari, $tgl_sampai);
        $eceran  = $this->getPenjualanEceran($tgl_dari, $tgl_sampai);
        $total_pendapatan = $grosir + $eceran;

        // --- PENGELUARAN ---
        $pakan      = $this->getBiayaPakan($tgl_dari, $tgl_sampai);
        $vitamin    = $this->getBiayaVitamin($tgl_dari, $tgl_sampai);
        $ayam       = $this->getBiayaAyam($tgl_dari, $tgl_sampai);
        $operasional = $this->getBiayaOperasional($tgl_dari, $tgl_sampai);
        $gaji       = $this->getBiayaGaji($tgl_dari, $tgl_sampai);
        $total_pengeluaran = $pakan + $vitamin + $ayam + $operasional + $gaji;

        // --- LABA / RUGI ---
        $laba_rugi = $total_pendapatan - $total_pengeluaran;
        $margin    = ($total_pendapatan > 0)
                     ? round(($laba_rugi / $total_pendapatan) * 100, 2)
                     : 0;

        return [
            // Pendapatan
            'penjualan_grosir'  => $grosir,
            'penjualan_eceran'  => $eceran,
            'total_pendapatan'  => $total_pendapatan,

            // Pengeluaran
            'biaya_pakan'       => $pakan,
            'biaya_vitamin'     => $vitamin,
            'biaya_ayam'        => $ayam,
            'biaya_operasional' => $operasional,
            'biaya_gaji'        => $gaji,
            'total_pengeluaran' => $total_pengeluaran,

            // Hasil
            'laba_rugi'         => $laba_rugi,
            'margin_persen'     => $margin,
            'status'            => $laba_rugi >= 0 ? 'LABA' : 'RUGI',
        ];
    }

    /**
     * Tren P&L bulanan untuk chart (12 bulan terakhir).
     */
    public function getTrendBulanan($tahun)
    {
        $query = $this->db->query("
            SELECT bulan, 
                   SUM(pendapatan) as pendapatan, 
                   SUM(pengeluaran) as pengeluaran,
                   SUM(pendapatan) - SUM(pengeluaran) as laba_rugi
            FROM (
                -- Penjualan Grosir
                SELECT MONTH(tgl_penjualan) as bulan, total_harga as pendapatan, 0 as pengeluaran
                FROM tbl_penjualan_grosir
                WHERE YEAR(tgl_penjualan) = ?

                UNION ALL

                -- Penjualan Eceran
                SELECT MONTH(tgl_penjualan) as bulan,
                       (COALESCE(total_rp,0) + COALESCE(total_retak_rp,0) + COALESCE(total_tm_rp,0) + COALESCE(total_ks_rp,0)) as pendapatan,
                       0 as pengeluaran
                FROM tbl_penjualan_eceran
                WHERE YEAR(tgl_penjualan) = ?

                UNION ALL

                -- Biaya Pakan
                SELECT MONTH(tgl_masuk) as bulan, 0 as pendapatan, total_harga as pengeluaran
                FROM tbl_pakan_masuk
                WHERE YEAR(tgl_masuk) = ?

                UNION ALL

                -- Biaya Vitamin
                SELECT MONTH(tgl_masuk) as bulan, 0 as pendapatan, total_harga as pengeluaran
                FROM tbl_vitamin_masuk
                WHERE YEAR(tgl_masuk) = ?

                UNION ALL

                -- Biaya Ayam
                SELECT MONTH(tgl_masuk) as bulan, 0 as pendapatan, total_harga as pengeluaran
                FROM tbl_ayam_masuk
                WHERE YEAR(tgl_masuk) = ?

                UNION ALL

                -- Pengeluaran Operasional
                SELECT MONTH(tgl_pengeluaran) as bulan, 0 as pendapatan, nominal as pengeluaran
                FROM tbl_pengeluaran_operasional
                WHERE YEAR(tgl_pengeluaran) = ?

                UNION ALL

                -- Gaji
                SELECT MONTH(tanggal_bayar) as bulan, 0 as pendapatan, gaji_bersih as pengeluaran
                FROM tbl_gaji_history
                WHERE YEAR(tanggal_bayar) = ?
            ) AS gabungan
            GROUP BY bulan
            ORDER BY bulan ASC
        ", [$tahun, $tahun, $tahun, $tahun, $tahun, $tahun, $tahun]);

        return $query->result();
    }

    /**
     * Daftar tahun yang tersedia untuk filter laporan.
     */
    public function getOptionTahun()
    {
        $query = $this->db->query("
            SELECT DISTINCT tahun FROM (
                SELECT YEAR(tgl_penjualan) as tahun FROM tbl_penjualan_grosir
                UNION
                SELECT YEAR(tgl_penjualan) as tahun FROM tbl_penjualan_eceran
                UNION
                SELECT YEAR(tgl_masuk) as tahun FROM tbl_pakan_masuk
                UNION
                SELECT YEAR(tgl_pengeluaran) as tahun FROM tbl_pengeluaran_operasional
            ) as t
            WHERE tahun IS NOT NULL
            ORDER BY tahun DESC
        ");
        return $query->result();
    }
}
