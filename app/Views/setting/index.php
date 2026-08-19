<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="mb-4">

    <h2>Pengaturan Sistem</h2>

    <p class="text-muted">
        Atur batas level air untuk sistem distribusi.
    </p>

</div>


<div class="row g-4">

    <!-- ========================= -->
    <!-- TOREN UTAMA -->
    <!-- ========================= -->

    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-header">
                <strong>Toren Utama</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label
                        for="levelUtamaMin"
                        class="form-label"
                    >
                        Level Minimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelUtamaMin"
                            class="form-control"
                            value="<?= esc($setting['level_utama_min']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Batas minimum sebelum distribusi dihentikan.
                    </small>

                </div>


                <div class="mb-3">

                    <label
                        for="levelUtamaMax"
                        class="form-label"
                    >
                        Level Maksimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelUtamaMax"
                            class="form-control"
                            value="<?= esc($setting['level_utama_max']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Level penuh toren utama.
                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- TOREN A -->
    <!-- ========================= -->

    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-header">
                <strong>Toren A</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label
                        for="levelAMin"
                        class="form-label"
                    >
                        Level Minimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelAMin"
                            class="form-control"
                            value="<?= esc($setting['level_a_min']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Batas minimum Toren A.
                    </small>

                </div>


                <div class="mb-3">

                    <label
                        for="levelAMax"
                        class="form-label"
                    >
                        Level Maksimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelAMax"
                            class="form-control"
                            value="<?= esc($setting['level_a_max']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Batas maksimum Toren A.
                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- TOREN B -->
    <!-- ========================= -->

    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-header">
                <strong>Toren B</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label
                        for="levelBMin"
                        class="form-label"
                    >
                        Level Minimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelBMin"
                            class="form-control"
                            value="<?= esc($setting['level_b_min']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Batas minimum Toren B.
                    </small>

                </div>


                <div class="mb-3">

                    <label
                        for="levelBMax"
                        class="form-label"
                    >
                        Level Maksimum
                    </label>

                    <div class="input-group">

                        <input
                            type="number"
                            id="levelBMax"
                            class="form-control"
                            value="<?= esc($setting['level_b_max']) ?>"
                            min="0"
                            max="100"
                        >

                        <span class="input-group-text">
                            %
                        </span>

                    </div>

                    <small class="text-muted">
                        Batas maksimum Toren B.
                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- SIMPAN -->
    <!-- ========================= -->

    <div class="col-12">

        <div class="card card-widget">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <strong>
                            Simpan Pengaturan
                        </strong>

                        <p class="text-muted mb-0">
                            Perubahan akan digunakan sebagai parameter sistem.
                        </p>

                    </div>

                    <button
                        type="button"
                        id="saveSetting"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-save"></i>

                        Simpan Pengaturan

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="<?= base_url('assets/js/setting.js') ?>"></script>

<?= $this->endSection() ?>