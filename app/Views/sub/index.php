<h2>Tambah Sub Kriteria</h2>

<form action="<?= base_url('subkriteria/simpan') ?>" method="post">

Kriteria:
<select name="id_kriteria">
<?php foreach ($kriteria as $k): ?>
    <option value="<?= $k['id_kriteria'] ?>"><?= $k['nama_kriteria'] ?></option>
<?php endforeach; ?>
</select><br>

Nama Sub:
<input type="text" name="nama"><br>

Nilai:
<input type="number" step="0.01" name="nilai"><br>

<button type="submit">Simpan</button>
</form>