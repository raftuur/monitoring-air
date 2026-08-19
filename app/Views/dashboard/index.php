<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="dashboard-header mb-4">

    <h2 class="mb-1">
        Dashboard
    </h2>

    <p class="text-muted mb-0">
        Selamat datang,
        <strong><?= session('username') ?></strong>
    </p>

</div>


<!-- ========================= -->
<!-- SUMMARY CARDS -->
<!-- ========================= -->

<div class="dashboard-summary">

    <?= $this->include('dashboard/components/cards') ?>

</div>


<!-- ========================= -->
<!-- FLOW + STATUS -->
<!-- ========================= -->

<div class="row g-4 dashboard-row">

    <div class="col-xl-6 d-flex">

        <?= $this->include('dashboard/components/flow') ?>

    </div>


    <div class="col-xl-6 d-flex">

        <?= $this->include('dashboard/components/status') ?>

    </div>

</div>


<!-- ========================= -->
<!-- GRAFIK -->
<!-- ========================= -->

<div class="row mt-4">

    <div class="col-12">

        <?= $this->include('dashboard/components/chart') ?>

    </div>

</div>


<?= $this->endSection() ?>