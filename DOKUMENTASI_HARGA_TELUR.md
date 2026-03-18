# Dokumentasi Fitur Harga Telur

## Deskripsi
Fitur ini memungkinkan pengelolaan data harga telur per hari dengan berbagai jenis telur. Fitur ini terletak di menu **Data Master > Harga Telur**.

## Struktur Database

### Tabel: `tbl_harga_telur`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| Tanggal_Berlaku | DATE | Tanggal berlakunya harga (Primary Key) |
| Jenis_Telur | VARCHAR(50) | Jenis telur: TB, TM, KS, TE, TR (Primary Key) |
| Satuan_Jual | VARCHAR(10) | Satuan jual (Default: Butir) |
| Harga_Satuan_Butir | DECIMAL(10,2) | Harga per butir dalam rupiah |

**Primary Key**: Kombinasi `Tanggal_Berlaku` dan `Jenis_Telur`

### Jenis Telur
- **TB**: Telur Besar
- **TM**: Telur Medium
- **KS**: Telur Kecil/Super
- **TE**: Telur Extra
- **TR**: Telur Retak

## File-file yang Dibuat/Dimodifikasi

### 1. Model
**File**: `application/models/Harga_telur_model.php`

**Method yang tersedia**:
- `getAll()` - Mengambil semua data harga telur, diurutkan berdasarkan tanggal (DESC) dan jenis telur (ASC)
- `add($data)` - Menambah data harga telur baru
- `getById($tanggal, $jenis)` - Mengambil data harga telur berdasarkan tanggal dan jenis
- `update($tanggal, $jenis, $data)` - Mengupdate data harga telur
- `delete($tanggal, $jenis)` - Menghapus data harga telur
- `getLatestPriceByJenis($jenis)` - Mengambil harga terbaru untuk jenis telur tertentu
- `getPriceByDate($tanggal)` - Mengambil semua harga pada tanggal tertentu

### 2. Controller
**File**: `application/controllers/Harga_telur.php`

**Method yang tersedia**:
- `index()` - Menampilkan daftar harga telur
- `add()` - Form dan proses tambah harga telur
- `edit($tanggal, $jenis)` - Form dan proses edit harga telur
- `delete($tanggal, $jenis)` - Menghapus data harga telur

### 3. Views
**Folder**: `application/views/harga_telur/`

**File-file**:
- `list.php` - Halaman daftar harga telur dengan tabel
- `add.php` - Form tambah harga telur
- `edit.php` - Form edit harga telur

### 4. Navigasi
**File**: `application/views/_parts/header.php`

Menu "Harga Telur" ditambahkan di:
- Data Master (untuk Admin - Level 1)
- Data Master (untuk Pegawai - Level 2)

## Fitur-fitur

### 1. Daftar Harga Telur
- Menampilkan semua data harga telur dalam tabel
- Kolom: Tanggal Berlaku, Jenis Telur, Satuan Jual, Harga Satuan, Aksi
- Fitur DataTables untuk sorting, searching, dan pagination
- Tombol tambah data
- Tombol edit dan hapus per baris

### 2. Tambah Harga Telur
**Field yang tersedia**:
- **Tanggal Berlaku**: Input date (default: hari ini)
- **Jenis Telur**: Dropdown dengan pilihan TB, TM, KS, TE, TR
- **Satuan Jual**: Readonly, default "Butir"
- **Harga Satuan per Butir**: Input number (wajib diisi)

**Validasi**:
- Semua field wajib diisi (kecuali Satuan Jual yang otomatis)
- Harga harus berupa angka
- Kombinasi tanggal dan jenis telur harus unik (tidak boleh duplikat)

**Pesan Error**:
- Jika data sudah ada: "Data harga untuk jenis telur ini pada tanggal tersebut sudah ada!"
- Jika gagal simpan: "Gagal menyimpan data"

**Pesan Sukses**:
- "Data harga telur berhasil ditambahkan"

### 3. Edit Harga Telur
**Field yang dapat diedit**:
- **Harga Satuan per Butir** (hanya ini yang bisa diubah)

**Field readonly**:
- Tanggal Berlaku
- Jenis Telur
- Satuan Jual

**Validasi**:
- Harga harus berupa angka

**Pesan Error**:
- Jika data tidak ditemukan: "Data tidak ditemukan"
- Jika gagal update: "Gagal mengupdate data"

**Pesan Sukses**:
- "Data harga telur berhasil diupdate"

### 4. Hapus Harga Telur
- Konfirmasi sebelum menghapus
- Pesan sukses: "Data harga telur berhasil dihapus"
- Pesan error: "Gagal menghapus data"

## Cara Penggunaan

### Menambah Harga Telur Baru
1. Buka menu **Data Master > Harga Telur**
2. Klik tombol **+** (Tambah Data)
3. Isi form:
   - Pilih tanggal berlaku (default: hari ini)
   - Pilih jenis telur dari dropdown
   - Masukkan harga per butir
4. Klik tombol **Simpan**

### Mengubah Harga Telur
1. Buka menu **Data Master > Harga Telur**
2. Klik tombol **Edit** (ikon pensil) pada baris yang ingin diubah
3. Ubah harga satuan per butir
4. Klik tombol **Update**

### Menghapus Harga Telur
1. Buka menu **Data Master > Harga Telur**
2. Klik tombol **Hapus** (ikon tempat sampah) pada baris yang ingin dihapus
3. Konfirmasi penghapusan
4. Data akan terhapus

## URL Routes

- **Daftar**: `http://localhost/SPD-WafiqFarm/harga_telur`
- **Tambah**: `http://localhost/SPD-WafiqFarm/harga_telur/add`
- **Edit**: `http://localhost/SPD-WafiqFarm/harga_telur/edit/{tanggal}/{jenis}`
- **Hapus**: `http://localhost/SPD-WafiqFarm/harga_telur/delete/{tanggal}/{jenis}`

## Contoh Data

```sql
INSERT INTO `tbl_harga_telur` 
(`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) 
VALUES
('2025-12-04', 'TB', 'Butir', 1500.00),
('2025-12-04', 'TM', 'Butir', 1400.00),
('2025-12-04', 'KS', 'Butir', 1300.00),
('2025-12-04', 'TE', 'Butir', 1600.00),
('2025-12-04', 'TR', 'Butir', 1000.00);
```

## Catatan Penting

1. **Primary Key Composite**: Tabel menggunakan kombinasi `Tanggal_Berlaku` dan `Jenis_Telur` sebagai primary key, sehingga untuk satu tanggal bisa ada beberapa harga untuk jenis telur yang berbeda.

2. **Satuan Default**: Satuan jual selalu "Butir" dan tidak dapat diubah.

3. **Format Harga**: Harga disimpan dalam format DECIMAL(10,2) untuk mendukung harga dengan desimal (contoh: 1500.50).

4. **Akses**: Fitur ini dapat diakses oleh Admin (Level 1) dan Pegawai (Level 2).

5. **Integrasi**: Harga telur ini dapat digunakan oleh modul penjualan untuk mengambil harga terbaru berdasarkan jenis telur.

## Troubleshooting

### Error: "Data harga untuk jenis telur ini pada tanggal tersebut sudah ada!"
**Solusi**: Gunakan fitur Edit untuk mengubah harga yang sudah ada, atau pilih tanggal/jenis telur yang berbeda.

### Error: "Data tidak ditemukan"
**Solusi**: Data mungkin sudah dihapus. Kembali ke halaman daftar dan coba lagi.

### Harga tidak muncul di dropdown
**Solusi**: Pastikan data sudah tersimpan dengan benar di database. Cek tabel `tbl_harga_telur`.
