<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-bold">Seleksi Kandidat</h1>
        <p class="text-gray-500 mt-1">Update status seleksi dan berikan catatan</p>
    </div>

    <!-- INFO PELAMAR -->
    <div class="bg-white rounded-2xl border p-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500 mb-1">Nama Pelamar</p>
                <h3 class="font-bold text-lg"><?= esc($lamaran['nama_pelamar']) ?></h3>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Posisi Dilamar</p>
                <h3 class="font-bold text-lg"><?= esc($lamaran['nama_pekerjaan']) ?></h3>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Email</p>
                <p class="font-semibold"><?= esc($lamaran['email']) ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Pendidikan</p>
                <p class="font-semibold"><?= esc($lamaran['pendidikan']) ?></p>
            </div>
        </div>
    </div>

    <!-- FORM SELEKSI -->
    <div class="bg-white rounded-2xl border p-6">

        <form
            method="post"
            action="<?= base_url('lamaran/update-seleksi') ?>"
            class="space-y-5"
        >
            <?= csrf_field() ?>
            <input type="hidden" name="id_lamaran" value="<?= $lamaran['id_lamaran'] ?>">

            <div>
                <label class="block font-semibold mb-2">Status Seleksi</label>
                <select name="status" required
                        class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">-- Pilih Status --</option>
                    <option value="lulus administrasi">Lulus Administrasi</option>
                    <option value="wawancara">Wawancara</option>
                    <option value="psikotes">Psikotes</option>
                    <option value="seleksi lanjutan">Seleksi Lanjutan</option>
                    <option value="diterima">Diterima</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-2">Catatan</label>
                <textarea name="catatan" rows="4"
                          class="w-full p-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                          placeholder="Tuliskan catatan seleksi..."></textarea>
            </div>

            <div class="flex gap-4">
                <a href="<?= base_url('pelamar') ?>"
                   class="px-6 py-3 rounded-xl bg-gray-200 hover:bg-gray-300 transition font-semibold">
                    Batal
                </a>
                <button type="submit"
                        class="bg-yellow-400 hover:bg-yellow-500 px-8 py-3 rounded-xl font-bold transition">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
