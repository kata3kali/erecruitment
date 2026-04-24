<h2>Form Lamaran</h2>

<form action="<?= base_url('lamaran/simpan') ?>" method="post">

<!-- id lowongan -->
<input type="hidden"
       name="id_lowongan"
       value="<?= $id_lowongan ?>">

<?php foreach($kriteria as $k): ?>

<label>
    <?= $k['nama_kriteria'] ?>
</label>

<br>

<select name="kriteria_<?= $k['id_kriteria'] ?>" required>

<?php if(isset($sub[$k['id_kriteria']])): ?>

<?php foreach($sub[$k['id_kriteria']] as $s): ?>

<option value="<?= $s['id_sub'] ?>">

<?= $s['nama_sub'] ?>

</option>

<?php endforeach; ?>

<?php endif; ?>

</select>

<br><br>

<?php endforeach; ?>

<button type="submit">

Kirim Lamaran

</button>

</form>