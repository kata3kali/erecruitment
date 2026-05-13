<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="space-y-6">

    <!-- HEADER -->

    <div>

        <h1 class="text-3xl font-bold">
            Update Tahap Rekrutmen
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola proses seleksi pelamar
        </p>

    </div>

    <!-- CARD DATA -->

    <div class="bg-white rounded-2xl border p-6">

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <p class="text-sm text-gray-500">
                    Nama Pelamar
                </p>

                <h3 class="font-bold text-lg">
                    <?= $lamaran['nama_pelamar'] ?>
                </h3>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Lowongan
                </p>

                <h3 class="font-bold text-lg">
                    <?= $lamaran['nama_pekerjaan'] ?>
                </h3>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Email
                </p>

                <h3 class="font-semibold">
                    <?= $lamaran['email'] ?>
                </h3>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Pendidikan
                </p>

                <h3 class="font-semibold">
                    <?= $lamaran['pendidikan'] ?>
                </h3>

            </div>

        </div>

    </div>

    <!-- FORM UPDATE -->

    <div class="bg-white rounded-2xl border p-6">

        <form
            action="<?= base_url(
                'lamaran/updateTahap/'.$lamaran['id_lamaran']
            ) ?>"
            method="post"
            enctype="multipart/form-data"
            class="space-y-5"
        >

            <!-- STATUS -->

            <div>

                <label class="block font-semibold mb-2">
                    Tahapan Rekrutmen
                </label>

                <select
                    name="status"
                    required
                    class="w-full h-12 px-4 rounded-xl border border-gray-300"
                >

                    <option value="">
                        -- Pilih Tahapan --
                    </option>

                    <option value="lulus administrasi">
                        Lulus Administrasi
                    </option>

                    <option value="wawancara">
                        Wawancara
                    </option>

                    <option value="psikotes">
                        Psikotes
                    </option>

                    <option value="seleksi lanjutan">
                        Seleksi Lanjutan
                    </option>

                    <option value="diterima">
                        Diterima
                    </option>

                    <option value="ditolak">
                        Ditolak
                    </option>

                </select>

            </div>

            <!-- CATATAN -->

            <div>

                <label class="block font-semibold mb-2">
                    Catatan HR
                </label>

                <textarea
                    name="catatan"
                    rows="5"
                    class="w-full p-4 rounded-xl border border-gray-300"
                    placeholder="Masukkan catatan proses seleksi..."
                ></textarea>

            </div>

            <!-- DOKUMEN -->

            <div>

                <label class="block font-semibold mb-2">
                    Upload Dokumen Pendukung
                </label>

                <input
                    type="file"
                    name="dokumen"
                    class="w-full border border-gray-300 rounded-xl p-3"
                >

                <p class="text-sm text-gray-500 mt-2">
                    Contoh:
                    Form Interview,
                    Hasil Psikotes,
                    Surat Panggilan,
                    dll
                </p>

            </div>

            <button
                type="submit"
                class="bg-yellow-400
                       hover:bg-yellow-500
                       px-6 py-3
                       rounded-xl
                       font-bold"
            >

                Simpan Tahapan

            </button>

        </form>

    </div>

    <!-- RIWAYAT -->

    <div class="bg-white rounded-2xl border overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold">
                Riwayat Tahapan
            </h2>

        </div>

        <div class="divide-y">

            <?php foreach($riwayat as $r): ?>

            <div class="p-6">

                <div class="flex justify-between">

                    <div>

                        <h3 class="font-bold capitalize">
                            <?= $r['tahapan'] ?>
                        </h3>

                        <p class="text-gray-600 mt-1">
                            <?= $r['catatan'] ?>
                        </p>

                    </div>

                    <div class="text-right">

                        <p class="text-sm text-gray-500">
                            <?= $r['created_at'] ?>
                        </p>

                        <?php if($r['dokumen']): ?>

                            <a
                                href="<?= base_url(
                                    'uploads/tahapan/'.$r['dokumen']
                                ) ?>"
                                target="_blank"
                                class="text-blue-600
                                       hover:underline
                                       text-sm"
                            >

                                Lihat Dokumen

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<?= $this->endSection() ?>