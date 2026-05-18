<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-8 flex justify-between items-end">

    <div>

        <h1 class="text-3xl font-bold text-[#201b11]">
            Ranking Results
        </h1>

        <p class="text-gray-500 mt-1">
            Simple Additive Weighting (SAW) ranking results
        </p>

    </div>

</div>

<!-- TABLE -->

<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-[#f5efe6] border-b">

                <tr>

                    <th class="px-6 py-4 text-left text-sm font-semibold">
                        Rank
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold">
                        Candidate
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold">
                        Final Score
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold">
                        Status
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>

            <?php foreach($hasil as $h): ?>

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- RANK -->

                    <td class="px-6 py-5">

                        <?php if($no == 1): ?>

                            <span class="bg-yellow-400 text-black px-3 py-1 rounded-lg font-bold">
                                #<?= $no ?>
                            </span>

                        <?php else: ?>

                            <span class="bg-gray-200 px-3 py-1 rounded-lg font-semibold">
                                #<?= $no ?>
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- NAMA -->

                    <td class="px-6 py-5">

                        <div>

                            <h3 class="font-semibold text-[#201b11]">
                                <?= $h['nama'] ?>
                            </h3>

                            <p class="text-sm text-gray-500">
                                Applicant Candidate
                            </p>

                        </div>

                    </td>

                    <!-- NILAI -->

                    <td class="px-6 py-5">

                        <span class="text-lg font-bold text-yellow-600">

                            <?= number_format($h['nilai'], 3) ?>

                        </span>

                    </td>

                    <!-- STATUS -->

                    <td class="px-6 py-5">

                        <?php

                        $status = strtolower($h['status']);

                        ?>

                        <?php if($status == 'diterima'): ?>

                            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-semibold">
                                Diterima
                            </span>

                        <?php elseif($status == 'ditolak'): ?>

                            <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-semibold">
                                Ditolak
                            </span>

                        <?php else: ?>

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm font-semibold">
                                <?= $h['status'] ?>
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- ACTION -->

                    <td class="px-6 py-5">

                        <div class="flex gap-2 justify-center">

                            <!-- UPDATE STATUS -->

                            <form method="post"
                                  action="<?= base_url('lamaran/update-status') ?>">

                                <input type="hidden"
                                       name="id_lamaran"
                                       value="<?= $h['id_lamaran'] ?>">

                                <select name="status"
                                        class="border rounded-lg px-3 py-2 text-sm">

                                    <option value="Diproses">
                                        Diproses
                                    </option>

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

                                <button type="submit"
                                        class="mt-2 w-full bg-black text-white px-3 py-2 rounded-lg text-sm hover:bg-gray-800 transition">

                                    Update

                                </button>

                            </form>

                            <!-- DETAIL -->

                            <a href="<?= base_url('lamaran/seleksi/' . $h['id_lamaran']) ?>">

                                <button class="bg-yellow-400 text-black px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90 transition">

                                    Seleksi

                                </button>

                            </a>

                        </div>

                    </td>

                </tr>

            <?php $no++; ?>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>