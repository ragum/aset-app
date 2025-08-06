<h1>Daftar Aset</h1>
<a href="/aset/create">Tambah Aset</a>
<?php if (session()->getFlashdata('success')): ?>
    <p style="color: green;"><?= session('success') ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <ul style="color: red;">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Kondisi</th>
            <th>Nilai</th>
            <th>Masa (th)</th>
            <th>Penyusutan</th>
            <th>Nilai Buku</th>
            <th>Aksi</th> <!-- Tambahkan ini -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($asets as $a): ?>
            <tr>
                <td><?= esc($a['kode_aset']) ?></td>
                <td><?= esc($a['nama_aset']) ?></td>
                <td><?= esc($a['kategori']) ?></td>
                <td><?= esc($a['lokasi']) ?></td>
                <td><?= esc($a['kondisi']) ?></td>
                <td>Rp <?= number_format($a['nilai']) ?></td>
                <td><?= esc($a['masa_manfaat']) ?></td>
                <td>Rp <?= number_format($a['penyusutan_total']) ?></td>
                <td>Rp <?= number_format($a['nilai_buku']) ?></td>
                <td>
                    <a href="/aset/edit/<?= esc($a['kode_aset']) ?>">Edit</a> |
                    <a href="/aset/delete/<?= esc($a['kode_aset']) ?>" onclick="return confirm('Yakin ingin menghapus?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

    <tfoot>
        <tr>
            <th colspan="7" style="text-align:right">TOTAL:</th>
            <th>Rp <?= number_format($total_penyusutan) ?></th>
            <th>Rp <?= number_format($total_nilai_buku) ?></th>
        </tr>
    </tfoot>
</table>

<a href="/aset/import">Import CSV</a> |
<a href="/aset/export">Export CSV</a>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color: green;"> <?= session('success') ?> </p>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <ul style="color: red;">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
