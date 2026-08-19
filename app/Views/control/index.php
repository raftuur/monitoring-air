<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="mb-4">

    <h2>Control Sistem</h2>

    <p class="text-muted mb-0">
        Kontrol pompa dan valve sistem monitoring air.
    </p>

</div>


<div class="row g-4">


    <!-- ========================= -->
    <!-- MODE SISTEM -->
    <!-- ========================= -->

    <div class="col-xl-4 col-lg-6">

        <div class="card card-widget h-100">

            <div class="card-header">

                <strong>
                    Mode Sistem
                </strong>

            </div>

            <div class="card-body d-flex flex-column">

                <div class="control-status text-center mb-4">

                    <div class="widget-icon bg-info mx-auto mb-3">

                        <i class="bi bi-cpu"></i>

                    </div>

                    <h2
                        id="modeSystem"
                        class="mb-2"
                    >
                        <?= esc($control['mode']) ?>
                    </h2>

                    <span
                        id="modeBadge"
                        class="badge <?= $control['mode'] === 'AUTO'
                            ? 'bg-success'
                            : 'bg-warning text-dark' ?>"
                    >

                        <?= $control['mode'] === 'AUTO'
                            ? 'Mode Otomatis'
                            : 'Mode Manual' ?>

                    </span>

                </div>


                <div class="control-buttons mt-auto">

                    <button
                        type="button"
                        id="autoModeButton"
                        class="btn btn-success w-100 mb-3"
                        <?= $control['mode'] === 'AUTO' ? 'disabled' : '' ?>
                    >

                        <i class="bi bi-cpu me-1"></i>

                        Mode AUTO

                    </button>


                    <button
                        type="button"
                        id="manualModeButton"
                        class="btn btn-warning w-100"
                        <?= $control['mode'] === 'MANUAL' ? 'disabled' : '' ?>
                    >

                        <i class="bi bi-hand-index me-1"></i>

                        Mode MANUAL

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- ========================= -->
    <!-- POMPA -->
    <!-- ========================= -->

    <div class="col-xl-4 col-lg-6">

        <div class="card card-widget h-100">

            <div class="card-header">

                <strong>
                    Pompa Utama
                </strong>

            </div>

            <div class="card-body d-flex flex-column">

                <div class="text-center mb-4">

                    <div
                        id="pumpIcon"
                        class="widget-icon bg-primary mx-auto mb-3"
                    >

                        <i class="bi bi-power"></i>

                    </div>


                    <small class="text-muted">
                        Status Pompa
                    </small>


                    <h2
                        id="pumpStatus"
                        class="mt-2 mb-2"
                    >
                        <?= esc($control['pump']) ?>
                    </h2>


                    <span
                        id="pumpBadge"
                        class="badge <?= $control['pump'] === 'ON'
                            ? 'bg-success'
                            : 'bg-danger' ?>"
                    >

                        <?= $control['pump'] === 'ON'
                            ? 'Pompa Aktif'
                            : 'Pompa Mati' ?>

                    </span>

                </div>


                <div class="mt-auto">

                    <button
                        type="button"
                        class="btn btn-primary w-100"
                        id="pumpButton"
                        <?= $control['mode'] !== 'MANUAL' ? 'disabled' : '' ?>
                    >

                        <i class="bi bi-power me-1"></i>

                        <?= $control['pump'] === 'ON'
                            ? 'Matikan Pompa'
                            : 'Nyalakan Pompa' ?>

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- ========================= -->
    <!-- VALVE -->
    <!-- ========================= -->

    <div class="col-xl-4 col-lg-12">

        <div class="card card-widget h-100">

            <div class="card-header">

                <strong>
                    Distribusi Air
                </strong>

            </div>

            <div class="card-body">


                <!-- Valve A -->

                <div class="control-item mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <strong>
                                Valve A
                            </strong>

                            <div class="small text-muted">
                                Jalur Distribusi A
                            </div>

                        </div>


                        <span
                            id="valveAStatus"
                            class="badge <?= $control['valve_a'] === 'OPEN'
                                ? 'bg-primary'
                                : 'bg-secondary' ?>"
                        >

                            <?= esc($control['valve_a']) ?>

                        </span>

                    </div>


                    <button
                        type="button"
                        class="btn btn-outline-primary w-100"
                        id="valveAButton"
                        <?= $control['mode'] !== 'MANUAL' ? 'disabled' : '' ?>
                    >

                        <i class="bi bi-arrow-left-right me-1"></i>

                        <?= $control['valve_a'] === 'OPEN'
                            ? 'Tutup Valve A'
                            : 'Buka Valve A' ?>

                    </button>

                </div>


                <hr>


                <!-- Valve B -->

                <div class="control-item mt-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <strong>
                                Valve B
                            </strong>

                            <div class="small text-muted">
                                Jalur Distribusi B
                            </div>

                        </div>


                        <span
                            id="valveBStatus"
                            class="badge <?= $control['valve_b'] === 'OPEN'
                                ? 'bg-primary'
                                : 'bg-secondary' ?>"
                        >

                            <?= esc($control['valve_b']) ?>

                        </span>

                    </div>


                    <button
                        type="button"
                        class="btn btn-outline-primary w-100"
                        id="valveBButton"
                        <?= $control['mode'] !== 'MANUAL' ? 'disabled' : '' ?>
                    >

                        <i class="bi bi-arrow-left-right me-1"></i>

                        <?= $control['valve_b'] === 'OPEN'
                            ? 'Tutup Valve B'
                            : 'Buka Valve B' ?>

                    </button>

                </div>

            </div>

        </div>

    </div>


</div>


<script src="<?= base_url('assets/js/control.js') ?>"></script>

<?= $this->endSection() ?>