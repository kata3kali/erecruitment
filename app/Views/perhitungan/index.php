<h2>Hasil Ranking SAW</h2>

<table border="1" cellpadding="8">

<tr>
    <th>Ranking</th>
    <th>Nama</th>
    <th>Nilai</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; ?>

<?php foreach($hasil as $h): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $h['nama'] ?></td>

<td><?= number_format($h['nilai'],3) ?></td>

<td><?= $h['status'] ?></td>

<td>

<form method="post"
      action="<?= base_url('lamaran/update-status') ?>">

<input type="hidden"
       name="id_lamaran"
       value="<?= $h['id_lamaran'] ?>">

<select name="status">

<option value="Diproses">Diproses</option>

<option value="Lolos Administrasi">
Lolos Administrasi
</option>

<option value="Interview">
Interview
</option>

<option value="Ditolak">
Ditolak
</option>

<option value="Diterima">
Diterima
</option>

</select>

<button type="submit">
Update
</button>

</form>

<br>

<!-- 🔥 TOMBOL SELEKSI DITAMBAHKAN DI SINI -->

<a href="<?= base_url(
    'lamaran/seleksi/' .
    $h['id_lamaran']
) ?>">

<button class="btn btn-primary btn-sm">
Seleksi
</button>

</a>

</td>

</tr>

<?php endforeach; ?>

</table>