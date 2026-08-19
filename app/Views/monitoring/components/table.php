<div class="card card-widget">

    <div class="card-header">
        <strong>Data Monitoring</strong>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Toren Utama</th>
                        <th>Toren A</th>
                        <th>Toren B</th>
                        <th>Flow A</th>
                        <th>Flow B</th>
                        <th>Pompa</th>
                        <th>Valve A</th>
                        <th>Valve B</th>
                    </tr>
                </thead>

                <tbody id="monitoringTableBody">

                    <?php if (!empty($monitoringData)) : ?>

                        <?php foreach ($monitoringData as $data) : ?>

                            <tr>

                                <td>
                                    <?= esc($data['created_at'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= esc($data['level_utama'] ?? 0) ?>%
                                </td>

                                <td>
                                    <?= esc($data['level_a'] ?? 0) ?>%
                                </td>

                                <td>
                                    <?= esc($data['level_b'] ?? 0) ?>%
                                </td>

                                <td>
                                    <?= esc($data['flow_a'] ?? 0) ?> L/min
                                </td>

                                <td>
                                    <?= esc($data['flow_b'] ?? 0) ?> L/min
                                </td>

                                <td>

                                    <span class="badge
                                        <?= ($data['pump'] ?? 'OFF') === 'ON'
                                            ? 'bg-success'
                                            : 'bg-danger' ?>">

                                        <?= esc($data['pump'] ?? 'OFF') ?>

                                    </span>

                                </td>

                                <td>

                                    <span class="badge
                                        <?= ($data['valve_a'] ?? 'CLOSE') === 'OPEN'
                                            ? 'bg-primary'
                                            : 'bg-secondary' ?>">

                                        <?= esc($data['valve_a'] ?? 'CLOSE') ?>

                                    </span>

                                </td>

                                <td>

                                    <span class="badge
                                        <?= ($data['valve_b'] ?? 'CLOSE') === 'OPEN'
                                            ? 'bg-primary'
                                            : 'bg-secondary' ?>">

                                        <?= esc($data['valve_b'] ?? 'CLOSE') ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>

                            <td colspan="9" class="text-center py-4 text-muted">

                                Belum ada data monitoring.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>