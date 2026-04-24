<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Lowongan</h5>
                <a href="<?= base_url('lowongan/list') ?>">Lihat Lowongan</a>
            </div>
        </div>

       

        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Pelamar</h5>
                <a href="<?= base_url('pelamar') ?>" class="btn btn-success btn-sm">Lihat</a>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card p-3 shadow">
                <h5>Perhitungan SAW</h5>
                <a href="<?= base_url('perhitungan') ?>">
                    <button class="btn btn-danger">
                        Proses
                    </button>
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>