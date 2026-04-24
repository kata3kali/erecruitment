<h2>Pilih Lowongan untuk Ranking</h2>

<table border="1" cellpadding="8">

<tr>
    <th>No</th>
    <th>Nama Pekerjaan</th>
    <th>Aksi</th>
</tr>

<?php $no=1; ?>

<?php foreach($lowongan as $l): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $l['nama_pekerjaan'] ?></td>

<td>

<a href="<?= base_url(
    'perhitungan/hasil/' .
    $l['id']
) ?>">

<button>
Lihat Ranking
</button>

</a>

</td>

</tr>

<?php endforeach; ?>

</table>