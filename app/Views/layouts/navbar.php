<nav class="navbar-custom">

    <div class="navbar-left">

        <button id="sidebarToggle" class="menu-btn">

            <i class="bi bi-list"></i>

        </button>

        <h5 class="page-title">
            Dashboard
        </h5>

    </div>

    <div class="navbar-right">

        <div class="user-dropdown dropdown">

            <button
                class="btn dropdown-toggle user-btn"
                data-bs-toggle="dropdown">

                <i class="bi bi-person-circle"></i>

                <?= session('username') ?>

            </button>

            <!-- Dropdown menu Logout telah dihapus -->

        </div>

    </div>

</nav>