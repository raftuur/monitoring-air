<div class="row g-4 mb-4">

    <!-- Toren Utama -->
    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            Toren Utama
                        </small>

                        <h2 id="monitorLevelUtama" class="mt-2 mb-1">
                            <?= esc($sensor['level_utama'] ?? 0) ?>%
                        </h2>

                        <span id="monitorStatusUtama"
                              class="badge bg-success">

                            Normal

                        </span>

                    </div>

                    <div class="widget-icon bg-primary">

                        <i class="bi bi-droplet-half"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="monitorProgressUtama"
                         class="progress-bar bg-primary"
                         style="width: <?= esc($sensor['level_utama'] ?? 0) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Toren A -->
    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            Toren A
                        </small>

                        <h2 id="monitorLevelA" class="mt-2 mb-1">
                            <?= esc($sensor['level_a'] ?? 0) ?>%
                        </h2>

                        <span id="monitorStatusA"
                              class="badge bg-success">

                            Normal

                        </span>

                    </div>

                    <div class="widget-icon bg-success">

                        <i class="bi bi-droplet"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="monitorProgressA"
                         class="progress-bar bg-success"
                         style="width: <?= esc($sensor['level_a'] ?? 0) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Toren B -->
    <div class="col-xl-4 col-md-6">

        <div class="card card-widget h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-muted">
                            Toren B
                        </small>

                        <h2 id="monitorLevelB" class="mt-2 mb-1">
                            <?= esc($sensor['level_b'] ?? 0) ?>%
                        </h2>

                        <span id="monitorStatusB"
                              class="badge bg-success">

                            Normal

                        </span>

                    </div>

                    <div class="widget-icon bg-warning">

                        <i class="bi bi-moisture"></i>

                    </div>

                </div>

                <div class="progress mt-4">

                    <div id="monitorProgressB"
                         class="progress-bar bg-warning"
                         style="width: <?= esc($sensor['level_b'] ?? 0) ?>%;">

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Flow Sensor -->

<div class="row g-4 mb-4">

    <!-- Flow A -->
    <div class="col-xl-6">

        <div class="card card-widget h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Flow Sensor A
                        </small>

                        <h3 id="monitorFlowA" class="mt-2 mb-0">

                            <?= esc($sensor['flow_a'] ?? 0) ?> L/min

                        </h3>

                    </div>

                    <div class="widget-icon bg-info">

                        <i class="bi bi-speedometer2"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Flow B -->
    <div class="col-xl-6">

        <div class="card card-widget h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Flow Sensor B
                        </small>

                        <h3 id="monitorFlowB" class="mt-2 mb-0">

                            <?= esc($sensor['flow_b'] ?? 0) ?> L/min

                        </h3>

                    </div>

                    <div class="widget-icon bg-info">

                        <i class="bi bi-speedometer2"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>