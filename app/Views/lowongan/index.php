<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

        
        <a
            href="<?= base_url('lowongan/tambah') ?>"
            class="bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-4 rounded-2xl font-bold transition flex items-center gap-2 w-fit"
        >

            <span class="material-symbols-outlined">
                add
            </span>

            Tambah Lowongan

        </a>

    </div>

    <!-- FLASH MESSAGE -->

    <?php if(session()->getFlashdata('success')): ?>

        <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-2xl mb-6">

            <?= session()->getFlashdata('success') ?>

        </div>

    <?php endif; ?>

    <!-- TABLE -->

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr>

                        <th class="text-left px-6 py-5 font-bold text-gray-600">
                            No
                        </th>

                        <th class="text-left px-6 py-5 font-bold text-gray-600">
                            Nama Pekerjaan
                        </th>

                        <th class="text-left px-6 py-5 font-bold text-gray-600">
                            Deskripsi
                        </th>

                        <th class="text-left px-6 py-5 font-bold text-gray-600">
                            Tanggal
                        </th>

                        <th class="text-center px-6 py-5 font-bold text-gray-600">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($lowongan)): ?>

                        <tr>

                            <td
                                colspan="5"
                                class="text-center py-16 text-gray-400"
                            >

                                Belum ada data lowongan

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php $no = 1; ?>

                    <?php foreach($lowongan as $l): ?>

                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                            <td class="px-6 py-5">

                                <?= $no++ ?>

                            </td>

                            <td class="px-6 py-5">

                                <div class="font-bold text-gray-800">

                                    <?= $l['nama_pekerjaan'] ?>

                                </div>

                            </td>

                            <td class="px-6 py-5 text-gray-600">

                                <?= character_limiter(
                                    $l['deskripsi'],
                                    80
                                ) ?>

                            </td>

                            <td class="px-6 py-5 text-gray-500">

                                <?= date(
                                    'd M Y',
                                    strtotime($l['created_at'])
                                ) ?>

                            </td>

                            <td class="px-6 py-5">

                                <div class="flex justify-center gap-3">

                                    <!-- EDIT -->

                                    <a
                                        href="<?= base_url(
                                            'lowongan/edit/'.$l['id']
                                        ) ?>"
                                        class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-xl transition flex items-center gap-2"
                                    >

                                        <span class="material-symbols-outlined text-[20px]">
                                            edit
                                        </span>

                                        Edit

                                    </a>

                                    <!-- HAPUS -->

                                    <a
                                        href="<?= base_url(
                                            'lowongan/hapus/'.$l['id']
                                        ) ?>"
                                        onclick="return confirm('Yakin hapus lowongan?')"
                                        class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl transition flex items-center gap-2"
                                    >

                                        <span class="material-symbols-outlined text-[20px]">
                                            delete
                                        </span>

                                        Hapus

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>