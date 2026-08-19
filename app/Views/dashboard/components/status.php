<div class="card card-widget mb-4">

    <div class="card-header">

        <strong>Status Sistem</strong>

    </div>

    <div class="card-body">

        <table class="table table-borderless align-middle mb-0">

            <tbody>

                <tr>

                    <td>Pompa</td>

                    <td class="text-end">

                        <span id="pumpStatus"
                              class="badge <?= $sensor['pump'] == 'ON' ? 'bg-success' : 'bg-danger' ?>">

                            <?= esc($sensor['pump']) ?>

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>Valve A</td>

                    <td class="text-end">

                        <span id="valveAStatus"
                              class="badge <?= $sensor['valve_a'] == 'OPEN' ? 'bg-primary' : 'bg-secondary' ?>">

                            <?= esc($sensor['valve_a']) ?>

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>Valve B</td>

                    <td class="text-end">

                        <span id="valveBStatus"
                              class="badge <?= $sensor['valve_b'] == 'OPEN' ? 'bg-primary' : 'bg-secondary' ?>">

                            <?= esc($sensor['valve_b']) ?>

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>