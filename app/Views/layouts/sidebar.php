<div id="sidebar" class="sidebar">

    <!-- Logo -->
    <div class="sidebar-header">

        <i class="bi bi-droplet-half"></i>

        <div>

            <h4>Monitoring Air</h4>

            <p>Admin Panel</p>

        </div>

    </div>

    <!-- Menu -->
    <div class="sidebar-menu">

        <a href="<?= base_url('dashboard') ?>"
           class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>">

            <i class="bi bi-speedometer2"></i>

            Dashboard

        </a>

        <a href="<?= base_url('monitoring') ?>"
           class="nav-link <?= uri_string() == 'monitoring' ? 'active' : '' ?>">

            <i class="bi bi-bar-chart-line"></i>

            Monitoring

        </a>

        <a href="<?= base_url('control') ?>"
           class="nav-link <?= uri_string() == 'control' ? 'active' : '' ?>">

            <i class="bi bi-sliders"></i>

            Control

        </a>

        <a href="<?= base_url('setting') ?>"
           class="nav-link <?= uri_string() == 'setting' ? 'active' : '' ?>">

            <i class="bi bi-gear"></i>

            Pengaturan

        </a>

    </div>

    <!-- Logout -->
    <div class="sidebar-footer">

        <a href="<?= base_url('logout') ?>" class="nav-link logout">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</div>