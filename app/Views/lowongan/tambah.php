<h2>Tambah Lowongan</h2>

<form action="<?= base_url('lowongan/simpan') ?>" method="post">

<label>Nama Pekerjaan</label><br>
<input type="text" name="nama_pekerjaan"><br><br>

<label>Deskripsi</label><br>
<textarea name="deskripsi"></textarea><br><br>

<button type="submit">Simpan</button>

</form>