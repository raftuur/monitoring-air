document.addEventListener('DOMContentLoaded', function () {

    const pumpButton = document.getElementById('pumpButton');
    const valveAButton = document.getElementById('valveAButton');
    const valveBButton = document.getElementById('valveBButton');

    const autoModeButton = document.getElementById('autoModeButton');
    const manualModeButton = document.getElementById('manualModeButton');


    /*
     * =========================
     * POMPA
     * =========================
     */

    if (pumpButton) {

        pumpButton.addEventListener('click', function () {

            const current =
                document.getElementById('pumpStatus').innerText.trim();

            const newStatus =
                current === 'ON' ? 'OFF' : 'ON';

            updateControl({
                pump: newStatus
            });

        });

    }


    /*
     * =========================
     * VALVE A
     * =========================
     */

    if (valveAButton) {

        valveAButton.addEventListener('click', function () {

            const current =
                document.getElementById('valveAStatus').innerText.trim();

            const newStatus =
                current === 'OPEN' ? 'CLOSE' : 'OPEN';

            updateControl({
                valve_a: newStatus
            });

        });

    }


    /*
     * =========================
     * VALVE B
     * =========================
     */

    if (valveBButton) {

        valveBButton.addEventListener('click', function () {

            const current =
                document.getElementById('valveBStatus').innerText.trim();

            const newStatus =
                current === 'OPEN' ? 'CLOSE' : 'OPEN';

            updateControl({
                valve_b: newStatus
            });

        });

    }


    /*
     * =========================
     * MODE AUTO
     * =========================
     */

    if (autoModeButton) {

        autoModeButton.addEventListener('click', function () {

            updateControl({
                mode: 'AUTO'
            });

        });

    }


    /*
     * =========================
     * MODE MANUAL
     * =========================
     */

    if (manualModeButton) {

        manualModeButton.addEventListener('click', function () {

            updateControl({
                mode: 'MANUAL'
            });

        });

    }


    /*
     * =========================
     * UPDATE CONTROL
     * =========================
     */

    function updateControl(data) {

        fetch('/api/control', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json'
            },

            body: JSON.stringify(data)

        })

        .then(response => response.json())

        .then(result => {

            console.log(result);

            if (!result.success) {

                alert(result.message);

                return;
            }

            updateControlUI(result.data);

        })

        .catch(error => {

            console.error(error);

            alert('Gagal menghubungi server');

        });

    }


    /*
     * =========================
     * UPDATE UI
     * =========================
     */

    function updateControlUI(data) {


        /*
         * POMPA
         */

        if (data.pump !== undefined) {

            const pump =
                document.getElementById('pumpStatus');

            pump.innerText = data.pump;

            pump.className =
                data.pump === 'ON'
                    ? 'badge bg-success'
                    : 'badge bg-danger';

            pumpButton.innerText =
                data.pump === 'ON'
                    ? 'Matikan Pompa'
                    : 'Nyalakan Pompa';

        }


        /*
         * VALVE A
         */

        if (data.valve_a !== undefined) {

            const valveA =
                document.getElementById('valveAStatus');

            valveA.innerText = data.valve_a;

            valveA.className =
                data.valve_a === 'OPEN'
                    ? 'badge bg-primary'
                    : 'badge bg-secondary';

            valveAButton.innerText =
                data.valve_a === 'OPEN'
                    ? 'Tutup Valve A'
                    : 'Buka Valve A';

        }


        /*
         * VALVE B
         */

        if (data.valve_b !== undefined) {

            const valveB =
                document.getElementById('valveBStatus');

            valveB.innerText = data.valve_b;

            valveB.className =
                data.valve_b === 'OPEN'
                    ? 'badge bg-primary'
                    : 'badge bg-secondary';

            valveBButton.innerText =
                data.valve_b === 'OPEN'
                    ? 'Tutup Valve B'
                    : 'Buka Valve B';

        }


        /*
         * MODE SISTEM
         */

        if (data.mode !== undefined) {

            const mode =
                document.getElementById('modeSystem');

            const badge =
                document.getElementById('modeBadge');

            mode.innerText = data.mode;


            if (data.mode === 'AUTO') {

                /*
                 * Tampilan Mode
                 */

                badge.className =
                    'badge bg-success';

                badge.innerText =
                    'Mode Otomatis';


                /*
                 * Tombol Mode
                 */

                autoModeButton.disabled = true;

                manualModeButton.disabled = false;


                /*
                 * KUNCI KONTROL MANUAL
                 */

                pumpButton.disabled = true;

                valveAButton.disabled = true;

                valveBButton.disabled = true;


            } else {

                /*
                 * Tampilan Mode
                 */

                badge.className =
                    'badge bg-warning text-dark';

                badge.innerText =
                    'Mode Manual';


                /*
                 * Tombol Mode
                 */

                autoModeButton.disabled = false;

                manualModeButton.disabled = true;


                /*
                 * BUKA KONTROL MANUAL
                 */

                pumpButton.disabled = false;

                valveAButton.disabled = false;

                valveBButton.disabled = false;

            }

        }

    }


    /*
     * =========================
     * SINKRONISASI AWAL
     * =========================
     *
     * Ambil mode dari tampilan
     * saat halaman pertama dibuka.
     */

    const currentMode =
        document.getElementById('modeSystem')?.innerText.trim();


    if (currentMode === 'AUTO') {

        pumpButton.disabled = true;

        valveAButton.disabled = true;

        valveBButton.disabled = true;

        autoModeButton.disabled = true;

        manualModeButton.disabled = false;

    }


    if (currentMode === 'MANUAL') {

        pumpButton.disabled = false;

        valveAButton.disabled = false;

        valveBButton.disabled = false;

        autoModeButton.disabled = false;

        manualModeButton.disabled = true;

    }

});