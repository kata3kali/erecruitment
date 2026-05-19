<?= $this->extend('layouts/pelamar') ?>

<?= $this->section('content') ?>

<style>
    body { background: #f8f5ef; }
</style>

<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="mb-5">
        <h1 class="fw-bold" style="font-size:30px;">
            Form Lamaran
        </h1>
        <p class="text-muted">
            Lengkapi form berikut untuk melamar posisi
            <strong><?= esc($lowongan['nama_pekerjaan']) ?></strong>
        </p>
    </div>

    <!-- ALERT -->
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 mb-4">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('lamaran/simpan') ?>" method="post">

        <input type="hidden" name="id_lowongan" value="<?= $id_lowongan ?>">

        <?php foreach($kriteria as $k): ?>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
            <div class="card-body p-5">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="
                        width:44px;height:44px;border-radius:12px;
                        background:#fff3cd;display:flex;
                        align-items:center;justify-content:center;
                        font-weight:700;color:#856404;
                    ">
                        <?= $k['bobot'] ?>%
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">
                            <?= esc($k['nama_kriteria']) ?>
                        </h5>
                        <small class="text-muted text-capitalize">
                            Atribut: <?= $k['atribut'] ?>
                        </small>
                    </div>
                </div>

                <?php if(isset($sub[$k['id_kriteria']]) && !empty($sub[$k['id_kriteria']])): ?>

                    <label class="fw-semibold mb-3 d-block">Pilih Kualifikasi</label>

                    <div class="row g-3">
                        <?php foreach($sub[$k['id_kriteria']] as $s): ?>
                        <div class="col-md-4">
                            <label class="d-block" style="cursor:pointer;">
                                <input
                                    type="radio"
                                    name="kriteria_<?= $k['id_kriteria'] ?>"
                                    value="<?= $s['id_sub'] ?>"
                                    required
                                    class="d-none kriteria-radio-<?= $k['id_kriteria'] ?>"
                                    onchange="selectOption(this)"
                                >
                                <div class="sub-option p-4 border rounded-4 text-center" style="transition:0.2s;">
                                    <div class="fw-bold mb-1"><?= esc($s['nama_sub']) ?></div>
                                    <small class="text-muted">Nilai: <?= $s['nilai'] ?></small>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                <?php else: ?>
                    <p class="text-muted fst-italic">Tidak ada sub kriteria tersedia</p>
                <?php endif; ?>

            </div>
        </div>

        <?php endforeach; ?>

        <!-- BUTTON -->
        <div class="d-flex gap-3 mt-4">
            <a href="<?= base_url('pelamar/dashboard') ?>"
               class="btn btn-outline-secondary px-4 py-3 rounded-4 fw-semibold">
                Batal
            </a>
            <button type="submit"
                    class="btn px-5 py-3 rounded-4 fw-bold"
                    style="background:#ffc107;border:none;">
                Kirim Lamaran
            </button>
        </div>

    </form>

</div>

<style>
.sub-option {
    background: #fff;
    border-color: #dee2e6 !important;
}
.sub-option:hover {
    border-color: #ffc107 !important;
    background: #fffdf0;
}
.sub-option.selected {
    border-color: #ffc107 !important;
    background: #fff3cd;
}
</style>

<script>
function selectOption(input) {
    // reset semua opsi dalam group yang sama
    const group = input.closest('.row');
    group.querySelectorAll('.sub-option').forEach(el => {
        el.classList.remove('selected');
    });
    input.nextElementSibling.classList.add('selected');
}

// Klik area card = pilih radio
document.querySelectorAll('.sub-option').forEach(el => {
    el.addEventListener('click', function(){
        const label = this.closest('label');
        const input = label.querySelector('input[type="radio"]');
        input.checked = true;
        selectOption(input);
    });
});
</script>

<?= $this->endSection() ?>
