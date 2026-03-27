<h2>Data Kriteria</h2>

<a href="<?= base_url('kriteria/tambah') ?>">Tambah Kriteria</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Bobot</th>
    <th>Atribut</th>
</tr>

<?php foreach ($kriteria as $k): ?>
<tr>
    <td><?= $k['nama_kriteria'] ?></td>
    <td><?= $k['bobot'] ?></td>
    <td><?= $k['atribut'] ?></td>
</tr>
<?php endforeach; ?>

</table>