<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- CARDS -->

<div class="grid
            grid-cols-1
            md:grid-cols-3
            gap-6 mb-8">

    <!-- TOTAL PELAMAR -->

    <div class="bg-white p-6 rounded-2xl border">

        <h3 class="text-gray-500 text-sm mb-2">
            Total Applicants
        </h3>

        <h1 class="text-4xl font-bold">
            <?= $total_pelamar ?>
        </h1>

    </div>

    <!-- LOWONGAN -->

    <div class="bg-white p-6 rounded-2xl border">

        <h3 class="text-gray-500 text-sm mb-2">
            Total Jobs
        </h3>

        <h1 class="text-4xl font-bold">
            <?= $total_lowongan ?>
        </h1>

    </div>

    <!-- HIRED -->

    <div class="bg-white p-6 rounded-2xl border">

        <h3 class="text-gray-500 text-sm mb-2">
            Accepted Candidates
        </h3>

        <h1 class="text-4xl font-bold">
            <?= $total_hired ?>
        </h1>

    </div>

</div>

<!-- TABLE -->

<div class="bg-white rounded-2xl border overflow-hidden">

    <div class="p-5 border-b">

        <h3 class="font-bold text-lg">
            Recent Applications
        </h3>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="text-left p-4">
                        ID Pelamar
                    </th>

                    <th class="text-left p-4">
                        Lowongan
                    </th>

                    <th class="text-left p-4">
                        Tanggal
                    </th>

                    <th class="text-left p-4">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php foreach($recent as $r): ?>

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4">
                        <?= $r['id_pelamar'] ?>
                    </td>

                    <td class="p-4">
                        <?= $r['id_lowongan'] ?>
                    </td>

                    <td class="p-4">
                        <?= $r['tanggal'] ?>
                    </td>

                    <td class="p-4">

                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">

                            <?= $r['status'] ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>