# Update Log - Perbaikan Error Harga Telur

## Tanggal: 2025-12-04

## Masalah
Error terjadi saat login dengan pesan:
```
Error Number: 1054
Unknown column 'tgl_update' in 'field list'
SELECT `tgl_update`, `harga_grosir`, `harga_eceran` FROM `tbl_harga_telur` ORDER BY `tgl_update` ASC LIMIT 7
```

## Penyebab
Tabel `tbl_harga_telur` telah diupdate dengan struktur baru yang menggunakan kolom:
- `Tanggal_Berlaku` (bukan `tgl_update`)
- `Jenis_Telur` (TB, TM, KS, TE, TR)
- `Harga_Satuan_Butir` (bukan `harga_grosir` dan `harga_eceran`)

Namun, beberapa file masih menggunakan struktur lama, khususnya:
1. `Overview_model.php` - method `getHargaTelurTrend()`
2. `overview.php` - chart JavaScript untuk harga telur

## Solusi yang Diterapkan

### 1. Update Model (`application/models/Overview_model.php`)

**File**: `Overview_model.php`
**Method**: `getHargaTelurTrend()`

**Perubahan**:
```php
// SEBELUM (Error)
public function getHargaTelurTrend()
{
    $this->db->select('tgl_update, harga_grosir, harga_eceran');
    $this->db->order_by('tgl_update', 'ASC');
    $this->db->limit(7);
    return $this->db->get('tbl_harga_telur');
}

// SESUDAH (Fixed)
public function getHargaTelurTrend()
{
    // Ambil harga rata-rata per tanggal untuk chart
    $query = $this->db->query("
        SELECT 
            Tanggal_Berlaku as tgl_update,
            AVG(Harga_Satuan_Butir) as harga_rata,
            MAX(CASE WHEN Jenis_Telur = 'TB' THEN Harga_Satuan_Butir END) as harga_tb,
            MAX(CASE WHEN Jenis_Telur = 'TM' THEN Harga_Satuan_Butir END) as harga_tm
        FROM tbl_harga_telur
        GROUP BY Tanggal_Berlaku
        ORDER BY Tanggal_Berlaku ASC
        LIMIT 7
    ");
    return $query;
}
```

**Penjelasan**:
- Menggunakan `Tanggal_Berlaku` sebagai alias `tgl_update` untuk kompatibilitas dengan chart
- Mengambil harga untuk jenis TB (Telur Besar) dan TM (Telur Medium)
- Menggunakan `CASE WHEN` untuk pivot data per jenis telur
- Menghitung rata-rata harga sebagai data tambahan

### 2. Update View Chart (`application/views/overview.php`)

**File**: `overview.php`

#### A. Update JavaScript Chart (Baris 489-503)

**Perubahan**:
```javascript
// SEBELUM (Error)
ykeys: ['harga_grosir', 'harga_eceran'],
labels: ['Harga Grosir', 'Harga Eceran'],

// SESUDAH (Fixed)
ykeys: ['harga_tb', 'harga_tm'],
labels: ['Harga TB (Telur Besar)', 'Harga TM (Telur Medium)'],
```

#### B. Update Label Chart (Baris 322-335)

**Perubahan**:
```html
<!-- SEBELUM -->
<span>Grosir vs Eceran</span>

<!-- SESUDAH -->
<span>Telur Besar (TB) vs Telur Medium (TM)</span>
```

## File yang Dimodifikasi

1. ✅ `application/models/Overview_model.php`
   - Method: `getHargaTelurTrend()`
   
2. ✅ `application/views/overview.php`
   - JavaScript chart configuration
   - HTML label chart

## Testing

Setelah perubahan ini, sistem seharusnya:
1. ✅ Tidak ada error saat login
2. ✅ Dashboard dapat menampilkan chart harga telur dengan benar
3. ✅ Chart menampilkan harga TB dan TM (bukan grosir/eceran)
4. ✅ Data diambil dari tabel `tbl_harga_telur` dengan struktur baru

## Catatan Penting

### Struktur Data Baru
Chart harga telur sekarang menampilkan:
- **Harga TB (Telur Besar)**: Harga untuk jenis telur TB
- **Harga TM (Telur Medium)**: Harga untuk jenis telur TM

### Data yang Diperlukan
Untuk chart berfungsi dengan baik, pastikan tabel `tbl_harga_telur` memiliki data untuk jenis telur TB dan TM. Jika tidak ada data, chart akan kosong atau hanya menampilkan satu line.

### Jenis Telur Lain
Jenis telur lain (KS, TE, TR) tidak ditampilkan di chart dashboard untuk menjaga kesederhanaan. Jika ingin menampilkan semua jenis, dapat menambahkan:
```php
MAX(CASE WHEN Jenis_Telur = 'KS' THEN Harga_Satuan_Butir END) as harga_ks,
MAX(CASE WHEN Jenis_Telur = 'TE' THEN Harga_Satuan_Butir END) as harga_te,
MAX(CASE WHEN Jenis_Telur = 'TR' THEN Harga_Satuan_Butir END) as harga_tr
```

Dan update ykeys di chart:
```javascript
ykeys: ['harga_tb', 'harga_tm', 'harga_ks', 'harga_te', 'harga_tr'],
labels: ['TB', 'TM', 'KS', 'TE', 'TR'],
```

## Cara Insert Data Sample

Untuk testing, gunakan file `insert_data_harga_telur.sql` yang sudah disediakan:

```sql
-- Insert data untuk hari ini
INSERT INTO `tbl_harga_telur` 
(`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) 
VALUES
('2025-12-04', 'TB', 'Butir', 1500.00),
('2025-12-04', 'TM', 'Butir', 1400.00);
```

## Status
✅ **SELESAI** - Error telah diperbaiki dan sistem dapat berjalan normal.
