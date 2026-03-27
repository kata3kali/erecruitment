<h2>Tambah Kriteria</h2>

<form action="<?= base_url('kriteria/simpan') ?>" method="post">
    Nama: <input type="text" name="nama"><br>
    Bobot: <input type="number" step="0.01" name="bobot"><br>

    Atribut:
    <select name="atribut">
        <option value="benefit">Benefit</option>
        <option value="cost">Cost</option>
    </select><br>

    <button type="submit">Simpan</button>
</form>