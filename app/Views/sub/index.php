<h1>this</h1>

<form method="post" action="/subkriteria">
    <?= csrf_field(); ?>

    <label>Nama Sub Kriteria</label><br>
    <input type="text" name="nama_sub" required><br><br>

    <label>Nilai</label><br>
    <input type="number" step="0.1" name="nilai" required><br><br>

    <button type="submit">Simpan</button>
</form>