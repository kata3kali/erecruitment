<!DOCTYPE html>
<html>
<head>
    <title>Edit Lowongan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Edit Lowongan</h2>

<form action="<?= base_url('lowongan/update/'.$lowongan['id']) ?>" method="post">

<div class="mb-3">
    <label>Nama Pekerjaan</label>

    <input type="text"
           name="nama_pekerjaan"
           value="<?= $lowongan['nama_pekerjaan'] ?>"
           class="form-control">
</div>

<div class="mb-3">
    <label>Deskripsi</label>

    <textarea name="deskripsi"
              class="form-control"><?= $lowongan['deskripsi'] ?></textarea>
</div>

<button type="submit" class="btn btn-primary">
    Update
</button>

<a href="<?= base_url('lowongan/list') ?>"
   class="btn btn-secondary">
   Kembali
</a>

</form>

</div>

</body>
</html>