<!DOCTYPE html>
<html>
<head>
    <title>Data Lowongan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Lowongan</h2>

        <a href="<?= base_url('lowongan/tambah') ?>" 
           class="btn btn-primary">
            + Tambah Lowongan
        </a>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Pekerjaan</th>
                        <th>Deskripsi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

            <tbody>

                <?php if (!empty($lowongan)): ?>

                    <?php $no=1; ?>
                    <?php foreach($lowongan as $l): ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $l['nama_pekerjaan'] ?></td>
                        <td><?= $l['deskripsi'] ?></td>

                        <td>

                            <a href="<?= base_url('lowongan/edit/'.$l['id']) ?>"
                            class="btn btn-warning btn-sm">
                            ✏ Edit
                            </a>

                            <a href="<?= base_url('lowongan/hapus/'.$l['id']) ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            🗑 Hapus
                            </a>

                            <a href="<?= base_url('kriteria/'.$l['id']) ?>"
                            class="btn btn-info btn-sm">
                            📋 Kriteria
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada data lowongan
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>