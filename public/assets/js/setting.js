document.addEventListener("DOMContentLoaded", function () {

    const saveButton = document.getElementById("saveSetting");

    if (!saveButton) {
        return;
    }

    saveButton.addEventListener("click", function () {

        const data = {
            level_utama_min: document.getElementById("levelUtamaMin").value,
            level_utama_max: document.getElementById("levelUtamaMax").value,

            level_a_min: document.getElementById("levelAMin").value,
            level_a_max: document.getElementById("levelAMax").value,

            level_b_min: document.getElementById("levelBMin").value,
            level_b_max: document.getElementById("levelBMax").value
        };

        // Validasi
        if (
            Number(data.level_utama_min) >= Number(data.level_utama_max) ||
            Number(data.level_a_min) >= Number(data.level_a_max) ||
            Number(data.level_b_min) >= Number(data.level_b_max)
        ) {

            alert("Nilai minimum harus lebih kecil dari nilai maksimum.");

            return;
        }

        saveButton.disabled = true;

        saveButton.innerHTML = `
            <span class="spinner-border spinner-border-sm"></span>
            Menyimpan...
        `;

        fetch("/api/setting", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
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

            alert("Pengaturan berhasil disimpan.");

        })

        .catch(error => {

            console.error(error);

            alert("Gagal menghubungi server.");

        })

        .finally(() => {

            saveButton.disabled = false;

            saveButton.innerHTML = `
                <i class="bi bi-save"></i>
                Simpan Pengaturan
            `;

        });

    });

});