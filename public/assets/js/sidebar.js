document.addEventListener("DOMContentLoaded", () => {

    const toggle = document.getElementById("sidebarToggle");
    const sidebar = document.getElementById("sidebar");

    if (!toggle || !sidebar) {
        return;
    }

    // Buka / tutup sidebar lewat tombol hamburger
    toggle.addEventListener("click", () => {

        sidebar.classList.toggle("show");

    });


    // Tutup sidebar setelah memilih menu di layar kecil
    const menuLinks = sidebar.querySelectorAll(".nav-link");

    menuLinks.forEach(link => {

        link.addEventListener("click", () => {

            if (window.innerWidth <= 992) {

                sidebar.classList.remove("show");

            }

        });

    });

});