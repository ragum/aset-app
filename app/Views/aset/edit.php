<h1>Edit Aset</h1>
<form action="/aset/update/<?= esc($aset['kode_aset']) ?>" method="post">
    <?= csrf_field() ?>
    <label>Nama Aset</label><br>
    <input type="text" name="nama_aset" value="<?= esc($aset['nama_aset']) ?>"><br>
    <label>Kategori</label><br>
    <input type="text" name="kategori" value="<?= esc($aset['kategori']) ?>"><br>
    <label>Lokasi</label><br>
    <input type="text" name="lokasi" value="<?= esc($aset['lokasi']) ?>"><br>
    <label>Kondisi</label><br>
    <input type="text" name="kondisi" value="<?= esc($aset['kondisi']) ?>"><br>
    <label>Foto</label><br>
    <input type="text" name="foto" value="<?= esc($aset['foto']) ?>"><br>
    <label>Nilai</label><br>
    <input type="number" name="nilai" value="<?= esc($detail['nilai'] ?? '') ?>"><br>
    <label>Tanggal Beli</label><br>
    <input type="date" name="tanggal_beli" value="<?= esc($detail['tanggal_beli'] ?? '') ?>"><br><br>
    <label for="masa_manfaat">Masa Manfaat (tahun)</label>
    <input type="number" name="masa_manfaat" id="masa_manfaat" value="<?= $detail['masa_manfaat'] ?? '' ?>" required>
    <br/>
    <button type="submit">Update</button>
</form>