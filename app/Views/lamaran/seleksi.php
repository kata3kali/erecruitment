<h2>Seleksi Kandidat</h2>

<form method="post"
      action="<?= base_url('lamaran/update-seleksi') ?>"
      enctype="multipart/form-data">

<input type="hidden"
       name="id_lamaran"
       value="<?= $lamaran['id'] ?>">

<h4>Administrasi</h4>

<select name="status">

<option>Diproses</option>
<option>Lolos</option>
<option>Ditolak</option>

</select>

<br><br>

<h4>Psikotes</h4>

<select name="psikotes_status">

<option>Belum</option>
<option>Lulus</option>
<option>Tidak Lulus</option>

</select>

<br><br>

Upload File Psikotes:

<input type="file"
       name="file_psikotes">

<br><br>

<h4>Wawancara</h4>

<select name="wawancara_status">

<option>Belum</option>
<option>Lulus</option>
<option>Tidak Lulus</option>

</select>

<br><br>

Upload File Wawancara:

<input type="file"
       name="file_wawancara">

<br><br>

<button type="submit">
Simpan
</button>

</form>