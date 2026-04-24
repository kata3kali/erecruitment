<h2>Status Lamaran Saya</h2>

<table border="1" cellpadding="8">

<tr>
    <th>No</th>
    <th>ID Lowongan</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php $no=1; ?>

<?php foreach($lamaran as $l): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= $l['id_lowongan'] ?></td>

<td><?= $l['tanggal'] ?></td>

<td><?= $l['status'] ?></td>

</tr>

<?php endforeach; ?>

</table>