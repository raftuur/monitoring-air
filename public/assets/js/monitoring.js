document.addEventListener("DOMContentLoaded", function () {

    console.log("Monitoring Loaded");

    const btnFilter = document.getElementById("btnFilter");

    if (btnFilter) {

        btnFilter.addEventListener("click", function () {

            const period = document.getElementById("filterPeriod").value;
            const sensor = document.getElementById("filterSensor").value;

            console.log("Filter:", period, sensor);

            loadMonitoring(period, sensor);

        });

    }

    // Load pertama kali
    loadMonitoring("today", "all");

    // Update setiap 5 detik
    setInterval(function () {

        const period = document.getElementById("filterPeriod").value;
        const sensor = document.getElementById("filterSensor").value;

        loadMonitoring(period, sensor);

    }, 5000);

});


function loadMonitoring(period, sensor) {

    const url =
        monitoringApiUrl +
        "?period=" +
        encodeURIComponent(period) +
        "&sensor=" +
        encodeURIComponent(sensor) +
        "&time=" +
        new Date().getTime();

    console.log("Request Monitoring:", url);

    fetch(url, {
        method: "GET",
        cache: "no-store"
    })

        .then(response => {

            if (!response.ok) {
                throw new Error(
                    "HTTP Error: " + response.status
                );
            }

            return response.json();

        })

        .then(result => {

            console.log("Monitoring Response:", result);

            if (!result.success) {

                console.error(
                    result.message || "Gagal mengambil data monitoring"
                );

                return;
            }

            renderMonitoringTable(result.data);

        })

        .catch(error => {

            console.error(
                "Monitoring error:",
                error
            );

        });

}


function renderMonitoringTable(data) {

    const tbody =
        document.getElementById("monitoringTableBody");

    if (!tbody) {

        console.error(
            "monitoringTableBody tidak ditemukan"
        );

        return;
    }

    tbody.innerHTML = "";

    if (!data || data.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td
                    colspan="9"
                    class="text-center py-4 text-muted"
                >
                    Tidak ada data monitoring.
                </td>
            </tr>
        `;

        return;
    }

    data.forEach(function (item) {

        const pumpClass =
            item.pump === "ON"
                ? "bg-success"
                : "bg-danger";

        const valveAClass =
            item.valve_a === "OPEN"
                ? "bg-primary"
                : "bg-secondary";

        const valveBClass =
            item.valve_b === "OPEN"
                ? "bg-primary"
                : "bg-secondary";

        const row =
            document.createElement("tr");

        row.innerHTML = `

            <td>
                ${item.created_at ?? "-"}
            </td>

            <td>
                ${item.level_utama ?? 0}%
            </td>

            <td>
                ${item.level_a ?? 0}%
            </td>

            <td>
                ${item.level_b ?? 0}%
            </td>

            <td>
                ${item.flow_a ?? 0} L/min
            </td>

            <td>
                ${item.flow_b ?? 0} L/min
            </td>

            <td>
                <span class="badge ${pumpClass}">
                    ${item.pump ?? "OFF"}
                </span>
            </td>

            <td>
                <span class="badge ${valveAClass}">
                    ${item.valve_a ?? "CLOSE"}
                </span>
            </td>

            <td>
                <span class="badge ${valveBClass}">
                    ${item.valve_b ?? "CLOSE"}
                </span>
            </td>

        `;

        tbody.appendChild(row);

    });

}