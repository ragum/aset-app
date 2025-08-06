<h1>Import Aset dari CSV</h1>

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

<form action="/aset/import" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="file" name="file" accept=".csv" required>
    <button type="submit">Import</button>
</form>