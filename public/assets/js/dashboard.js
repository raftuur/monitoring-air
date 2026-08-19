document.addEventListener("DOMContentLoaded", function () {

    console.log("Dashboard Loaded");

    let waterChart = null;

    let chartLabels = [];
    let chartUtama = [];
    let chartA = [];
    let chartB = [];


    // ==========================================
    // INIT CHART
    // ==========================================

    function initWaterChart() {

        const canvas = document.getElementById("waterChart");

        if (!canvas) {
            console.error("Canvas waterChart tidak ditemukan");
            return;
        }

        const ctx = canvas.getContext("2d");


        waterChart = new Chart(ctx, {

            type: "line",

            data: {

                labels: chartLabels,

                datasets: [

                    {
                        label: "Toren Utama",

                        data: chartUtama,

                        borderWidth: 2,

                        tension: 0.3,

                        fill: false
                    },

                    {
                        label: "Toren A",

                        data: chartA,

                        borderWidth: 2,

                        tension: 0.3,

                        fill: false
                    },

                    {
                        label: "Toren B",

                        data: chartB,

                        borderWidth: 2,

                        tension: 0.3,

                        fill: false
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: "index"
                },

                scales: {

                    y: {

                        min: 0,

                        max: 100,

                        ticks: {

                            callback: function (value) {

                                return value + "%";

                            }

                        },

                        title: {

                            display: true,

                            text: "Level Air"

                        }

                    },

                    x: {

                        title: {

                            display: true,

                            text: "Waktu"

                        }

                    }

                },

                plugins: {

                    legend: {

                        display: true,

                        position: "top"

                    }

                }

            }

        });

    }


    // ==========================================
    // LOAD DASHBOARD
    // ==========================================

    function loadDashboard() {

        fetch("/api/latest?time=" + new Date().getTime(), {

            cache: "no-store"

        })

        .then(response => response.json())

        .then(result => {

            console.log(result);

            if (!result.success) {

                return;

            }


            const data = result.data;


            // ==========================================
            // LEVEL UTAMA
            // ==========================================

            document.getElementById("levelUtama").innerHTML =
                data.level_utama + "%";

            document.getElementById("progressUtama").style.width =
                data.level_utama + "%";


            // ==========================================
            // LEVEL A
            // ==========================================

            document.getElementById("levelA").innerHTML =
                data.level_a + "%";

            document.getElementById("progressA").style.width =
                data.level_a + "%";


            // ==========================================
            // LEVEL B
            // ==========================================

            document.getElementById("levelB").innerHTML =
                data.level_b + "%";

            document.getElementById("progressB").style.width =
                data.level_b + "%";


            // ==========================================
            // FLOW A
            // ==========================================

            document.getElementById("flowA").innerHTML =
                data.flow_a + " L/min";


            // ==========================================
            // VOLUME A
            // ==========================================

            document.getElementById("volumeA").innerHTML =
                data.volume_a + " L";


            // ==========================================
            // FLOW B
            // ==========================================

            document.getElementById("flowB").innerHTML =
                data.flow_b + " L/min";


            // ==========================================
            // VOLUME B
            // ==========================================

            document.getElementById("volumeB").innerHTML =
                data.volume_b + " L";


            // ==========================================
            // MODE
            // ==========================================

            document.getElementById("modeSystem").innerHTML =
                data.mode;


            const badge =
                document.getElementById("modeBadge");


            if (data.mode === "AUTO") {

                badge.className =
                    "badge bg-success";

                badge.innerHTML =
                    "Mode Otomatis";

            } else {

                badge.className =
                    "badge bg-warning text-dark";

                badge.innerHTML =
                    "Mode Manual";

            }


            // ==========================================
            // POMPA
            // ==========================================

            const pump =
                document.getElementById("pumpStatus");


            pump.innerHTML =
                data.pump;


            if (data.pump === "ON") {

                pump.className =
                    "badge bg-success";

            } else {

                pump.className =
                    "badge bg-danger";

            }


            // ==========================================
            // VALVE A
            // ==========================================

            const valveA =
                document.getElementById("valveAStatus");


            valveA.innerHTML =
                data.valve_a;


            if (data.valve_a === "OPEN") {

                valveA.className =
                    "badge bg-primary";

            } else {

                valveA.className =
                    "badge bg-secondary";

            }


            // ==========================================
            // VALVE B
            // ==========================================

            const valveB =
                document.getElementById("valveBStatus");


            valveB.innerHTML =
                data.valve_b;


            if (data.valve_b === "OPEN") {

                valveB.className =
                    "badge bg-primary";

            } else {

                valveB.className =
                    "badge bg-secondary";

            }


            // ==========================================
            // UPDATE CHART
            // ==========================================

            updateWaterChart(data);

        })

        .catch(error => {

            console.error("Dashboard Error:", error);

        });

    }


    // ==========================================
    // UPDATE CHART
    // ==========================================

    function updateWaterChart(data) {

        if (!waterChart) {

            return;

        }


        const now = new Date();

        const time =
            now.toLocaleTimeString("id-ID", {

                hour: "2-digit",

                minute: "2-digit",

                second: "2-digit"

            });


        chartLabels.push(time);

        chartUtama.push(Number(data.level_utama));

        chartA.push(Number(data.level_a));

        chartB.push(Number(data.level_b));


        // Maksimal 20 titik data

        if (chartLabels.length > 20) {

            chartLabels.shift();

            chartUtama.shift();

            chartA.shift();

            chartB.shift();

        }


        waterChart.update();

    }


    // ==========================================
    // START
    // ==========================================

    initWaterChart();

    loadDashboard();


    // Update setiap 5 detik

    setInterval(function () {

        console.log("Reload Data");

        loadDashboard();

    }, 5000);

});