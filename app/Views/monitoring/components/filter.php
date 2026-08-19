<div class="card card-widget mb-4">

    <div class="card-body">

        <div class="row g-3 align-items-end">

            <!-- Periode -->
            <div class="col-md-4">

                <label for="filterPeriod" class="form-label">
                    Periode
                </label>

                <select id="filterPeriod" class="form-select">

                    <option value="today">
                        Hari Ini
                    </option>

                    <option value="7days">
                        7 Hari Terakhir
                    </option>

                    <option value="30days">
                        30 Hari Terakhir
                    </option>

                    <option value="all">
                        Semua Data
                    </option>

                </select>

            </div>

            <!-- Sensor -->
            <div class="col-md-4">

                <label for="filterSensor" class="form-label">
                    Sensor
                </label>

                <select id="filterSensor" class="form-select">

                    <option value="all">
                        Semua Sensor
                    </option>

                    <option value="utama">
                        Toren Utama
                    </option>

                    <option value="a">
                        Toren A
                    </option>

                    <option value="b">
                        Toren B
                    </option>

                    <option value="flow_a">
                        Flow Sensor A
                    </option>

                    <option value="flow_b">
                        Flow Sensor B
                    </option>

                </select>

            </div>

            <!-- Tombol -->
            <div class="col-md-4">

                <button
                    type="button"
                    id="btnFilter"
                    class="btn btn-primary w-100"
                >

                    <i class="bi bi-funnel"></i>

                    Terapkan Filter

                </button>

            </div>

        </div>

    </div>

</div>