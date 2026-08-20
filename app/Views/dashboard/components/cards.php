<?php

function getLevelStatus($level)
{
    $level = (float) $level;

    if ($level < 60) {
        return [
            'text'  => 'Rendah',
            'class' => 'bg-danger'
        ];
    }

    if ($level >= 95) {
        return [
            'text'  => 'Penuh',
            'class' => 'bg-primary'
        ];
    }

    return [
        'text'  => 'Normal',
        'class' => 'bg-success'
    ];
}

$statusUtama = getLevelStatus($sensor['level_utama']);
$statusA     = getLevelStatus($sensor['level_a']);
$statusB     = getLevelStatus($sensor['level_b']);

?>

<div class="row">

    <!-- Toren Utama -->
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card card-widget">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">
                            Toren Utama
                        </small>

                        <h2 id="levelUtama" class="mt-2">
                            <?= esc($sensor['level_utama']) ?>%
                        </h2>

                        <span id="statusUtama"
                              class="badge <?= $statusUtama['class'] ?>">

                            <?= $statusUtama['text'] ?>

                        </span>

                    </div>

                    <div class="widget-icon bg-primary">

                        <i class="bi bi-droplet-half"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="progressUtama"
                         class="progress-bar bg-primary"
                         style="width: <?= esc($sensor['level_utama']) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Toren A -->
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card card-widget">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">
                            Toren A
                        </small>

                        <h2 id="levelA" class="mt-2">
                            <?= esc($sensor['level_a']) ?>%
                        </h2>

                        <span id="statusA"
                              class="badge <?= $statusA['class'] ?>">

                            <?= $statusA['text'] ?>

                        </span>

                    </div>

                    <div class="widget-icon bg-success">

                        <i class="bi bi-droplet"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="progressA"
                         class="progress-bar bg-success"
                         style="width: <?= esc($sensor['level_a']) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Toren B -->
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card card-widget">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">
                            Toren B
                        </small>

                        <h2 id="levelB" class="mt-2">
                            <?= esc($sensor['level_b']) ?>%
                        </h2>

                        <span id="statusB"
                              class="badge <?= $statusB['class'] ?>">

                            <?= $statusB['text'] ?>

                        </span>

                    </div>

                    <div class="widget-icon bg-warning">

                        <i class="bi bi-moisture"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="progressB"
                         class="progress-bar bg-warning"
                         style="width: <?= esc($sensor['level_b']) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Mode -->
    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card card-widget">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <small class="text-muted">
                            Mode Sistem
                        </small>

                        <h2 id="modeSystem" class="mt-2">
                            <?= esc($sensor['mode']) ?>
                        </h2>

                        <span id="modeBadge"
                              class="badge <?= $sensor['mode'] == 'AUTO'
                                  ? 'bg-success'
                                  : 'bg-warning text-dark' ?>">

                            <?= $sensor['mode'] == 'AUTO'
                                ? 'Mode Otomatis'
                                : 'Mode Manual' ?>

                        </span>

                    </div>

                    <div class="widget-icon bg-info">

                        <i class="bi bi-cpu"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>