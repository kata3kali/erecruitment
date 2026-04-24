<?= $this->extend('layouts/pelamar') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">
    Selamat Datang 👋
</h3>

<div class="row g-3">

    <!-- LOWONGAN -->
    <div class="col-md-6">

        <div class="card shadow border-0">

            <div class="card-body">

                <h5 class="card-title">
                    Lihat Lowongan
                </h5>

                <p class="text-muted">
                    Lihat daftar lowongan pekerjaan yang tersedia.
                </p>

                <a href="<?= base_url('lowongan') ?>" 
                   class="btn btn-primary">

                    Lihat Lowongan

                </a>

            </div>

        </div>

    </div>

    <!-- STATUS -->
    <div class="col-md-6">

        <div class="card shadow border-0">

            <div class="card-body">

                <h5 class="card-title">
                    Status Lamaran
                </h5>

                <p class="text-muted">
                    Cek status lamaran yang sudah Anda kirim.
                </p>

                <a href="<?= base_url('lamaran/status') ?>" 
                   class="btn btn-success">

                    Status Lamaran Saya

                </a>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>