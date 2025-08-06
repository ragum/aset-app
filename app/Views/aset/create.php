<h1>Tambah Aset</h1>
<form action="/aset/store" method="post">
    <?= csrf_field() ?>
    <label>Kode Aset</label><br>
    <input type="text" name="kode_aset"><br>
    <label>Nama Aset</label><br>
    <input type="text" name="nama_aset"><br>
    <label>Kategori</label><br>
    <input type="text" name="kategori"><br>
    <label>Lokasi</label><br>
    <input type="text" name="lokasi"><br>
    <label>Kondisi</label><br>
    <input type="text" name="kondisi"><br>
    <label>Foto (opsional)</label><br>
    <input type="text" name="foto"><br>
    <label>Nilai</label><br>
    <input type="number" name="nilai"><br>
    <label>Tanggal Beli</label><br>
    <input type="date" name="tanggal_beli"><br><br>
    <div>
        <label for="masa_manfaat">Masa Manfaat (tahun)</label>
        <input type="number" name="masa_manfaat" id="masa_manfaat" required value="<?= old('masa_manfaat', $detail['masa_manfaat'] ?? '') ?>">
    </div>
    <button type="submit">Simpan</button>
</form>