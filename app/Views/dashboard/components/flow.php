<div class="card card-widget mb-4">

    <div class="card-header">

        <strong>
            Debit & Volume Air
        </strong>

    </div>

    <div class="card-body">

        <table class="table table-borderless align-middle mb-0">

            <tbody>

                <tr>
                    <td>Flow Sensor A</td>

                    <td class="text-end">
                        <strong id="flowA">
                            <?= esc($sensor['flow_a']) ?> L/min
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td>Volume Air A</td>

                    <td class="text-end">
                        <strong id="volumeA">
                            <?= esc($sensor['volume_a']) ?> L
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td>Flow Sensor B</td>

                    <td class="text-end">
                        <strong id="flowB">
                            <?= esc($sensor['flow_b']) ?> L/min
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td>Volume Air B</td>

                    <td class="text-end">
                        <strong id="volumeB">
                            <?= esc($sensor['volume_b']) ?> L
                        </strong>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>