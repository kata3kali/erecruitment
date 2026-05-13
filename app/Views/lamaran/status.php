<?= $this->extend('layouts/pelamar') ?>

<?= $this->section('content') ?>

<style>

    .page-title{

        font-size:32px;
        font-weight:700;
        color:#2b2b2b;
    }

    .page-subtitle{

        color:#777;
        margin-top:8px;
    }

    .application-card{

        border:none;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 4px 20px rgba(0,0,0,0.05);
        background:#fff;
    }

    .table thead{

        background:#fff3cd;
    }

    .table thead th{

        border:none;
        color:#6c4f00;
        font-weight:600;
        padding:18px;
    }

    .table tbody td{

        padding:20px 18px;
        vertical-align:middle;
        border-color:#f1f1f1;
    }

    .job-title{

        font-size:18px;
        font-weight:600;
        color:#222;
    }

    .job-desc{

        font-size:14px;
        color:#777;
        margin-top:4px;
    }

    .status-badge{

        padding:8px 14px;
        border-radius:30px;
        font-size:13px;
        font-weight:600;
        display:inline-block;
    }

    .status-diproses{

        background:#fff3cd;
        color:#856404;
    }

    .status-lolos{

        background:#d1e7dd;
        color:#0f5132;
    }

    .status-wawancara{

        background:#cfe2ff;
        color:#084298;
    }

    .status-psikotes{

        background:#e2d9f3;
        color:#59359a;
    }

    .status-hired{

        background:#198754;
        color:#fff;
    }

    .empty-card{

        background:#fff;
        border-radius:24px;
        padding:60px 30px;
        text-align:center;
        box-shadow:0 4px 20px rgba(0,0,0,0.05);
    }

</style>

<div class="container-fluid">

    <!-- HEADER -->

    <div class="mb-5">

        <h1 class="page-title">
            My Applications
        </h1>

        <p class="page-subtitle">
            Pantau seluruh progres lamaran pekerjaan Anda di sini.
        </p>

    </div>

    <?php if(empty($lamaran)): ?>

        <div class="empty-card">

            <h4 class="mb-3">
                Belum Ada Lamaran
            </h4>

            <p class="text-muted mb-4">
                Anda belum melamar pekerjaan apapun.
            </p>

            <a
                href="<?= base_url('lowongan') ?>"
                class="btn btn-warning px-4"
            >
                Lihat Lowongan
            </a>

        </div>

    <?php else: ?>

        <div class="application-card">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                        <tr>

                            <th>Job Position</th>
                            <th class="text-center">
                                Status
                            </th>

                            <th class="text-end">
                                Application Date
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach($lamaran as $l): ?>

                        <?php

                            $statusClass = '';

                            switch(strtolower($l['status'])){

                                case 'diproses':
                                    $statusClass = 'status-diproses';
                                    break;

                                case 'lolos administrasi':
                                    $statusClass = 'status-lolos';
                                    break;

                                case 'wawancara':
                                    $statusClass = 'status-wawancara';
                                    break;

                                case 'tes psikotes':
                                    $statusClass = 'status-psikotes';
                                    break;

                                case 'hired':
                                    $statusClass = 'status-hired';
                                    break;
                            }

                        ?>

                        <tr>

                            <td>

                                <div class="job-title">

                                    <?= $l['nama_pekerjaan'] ?>

                                </div>

                                <div class="job-desc">

                                    <?= character_limiter(
                                        $l['deskripsi'],
                                        90
                                    ) ?>

                                </div>

                            </td>

                            <td class="text-center">

                                <span class="status-badge <?= $statusClass ?>">

                                    <?= $l['status'] ?>

                                </span>

                            </td>

                            <td class="text-end text-muted">

                                <?= date(
                                    'd M Y',
                                    strtotime($l['tanggal'])
                                ) ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>