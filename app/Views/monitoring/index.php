<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

<div class="mb-4">

    <h2>Monitoring Sensor</h2>

    <p class="text-muted">

        Monitoring data sensor secara realtime.

    </p>

</div>

<?= $this->include('monitoring/components/filter') ?>

<?= $this->include('monitoring/components/cards') ?>

<?= $this->include('monitoring/components/table') ?>

<?= $this->endSection() ?>