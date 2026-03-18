<?php $this->load->view('_parts/header') ?>
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <form action="<?php echo site_url('pengeluaran/add') ?>" method="post" class="form-horizontal">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Tambah Pengeluaran</h3>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Tanggal</label>
                            <div class="col-md-9">
                                <input type="date" name="tgl_pengeluaran" class="form-control" value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Kategori</label>
                            <div class="col-md-9">
                                <select name="kategori" class="form-control">
                                    <option value="Gaji">Gaji</option>
                                    <option value="Listrik">Listrik</option>
                                    <option value="Obat">Obat</option>
                                    <option value="Vitamin">Vitamin</option>
                                    <option value="Pakan">Pakan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Supplier (Opsional)</label>
                            <div class="col-md-9">
                                <select name="id_supplier" class="form-control">
                                    <option value="">-- Pilih Supplier --</option>
                                    <?php foreach ($supplier as $s): ?>
                                        <option value="<?php echo $s->id_supplier ?>"><?php echo $s->nama ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Nama Barang</label>
                            <div class="col-md-9">
                                <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Pakan Ayam A">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Qty</label>
                            <div class="col-md-9">
                                <input type="number" id="qty" name="qty" class="form-control" required value="1" oninput="hitungTotal()">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Harga Satuan (Rp)</label>
                            <div class="col-md-9">
                                <input type="number" id="harga" name="harga_satuan" class="form-control" required placeholder="0" oninput="hitungTotal()">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Total (Rp)</label>
                            <div class="col-md-9">
                                <input type="number" id="total" class="form-control" readonly value="0">
                            </div>
                        </div>

                        <script>
                        function hitungTotal() {
                            var qty = document.getElementById('qty').value;
                            var harga = document.getElementById('harga').value;
                            var total = qty * harga;
                            document.getElementById('total').value = total;
                        }
                        </script>
                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary pull-right">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('_parts/footer') ?>
