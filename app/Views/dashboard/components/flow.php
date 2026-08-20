<div class="row g-4 mb-4">

    <!-- ========================= -->
    <!-- TOREN A -->
    <!-- ========================= -->

    <div class="col-lg-6">

        <div class="card card-widget h-100">

            <div class="card-header">

                <strong>
                    Debit & Volume Air Toren A
                </strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless align-middle mb-0">

                    <tbody>

                        <tr>

                            <td>
                                Flow Sensor A
                            </td>

                            <td class="text-end">

                                <strong id="flowA">
                                    <?= esc($sensor['flow_a']) ?> L/min
                                </strong>

                            </td>

                        </tr>

                        <tr>

                            <td>
                                Volume Air A
                            </td>

                            <td class="text-end">

                                <strong id="volumeA">
                                    <?= esc($sensor['volume_a']) ?> L
                                </strong>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- TOREN B -->
    <!-- ========================= -->

    <div class="col-lg-6">

        <div class="card card-widget h-100">

            <div class="card-header">

                <strong>
                    Debit & Volume Air Toren B
                </strong>

            </div>

            <div class="card-body">

                <table class="table table-borderless align-middle mb-0">

                    <tbody>

                        <tr>

                            <td>
                                Flow Sensor B
                            </td>

                            <td class="text-end">

                                <strong id="flowB">
                                    <?= esc($sensor['flow_b']) ?> L/min
                                </strong>

                            </td>

                        </tr>

                        <tr>

                            <td>
                                Volume Air B
                            </td>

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

    </div>

</div>