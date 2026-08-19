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

<script>
    const monitoringApiUrl = "<?= base_url('api/monitoring') ?>";
</script>

<script src="<?= base_url('assets/js/monitoring.js') ?>"></script>

<?= $this->endSection() ?>