<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand mb-0 h1" href="<?= site_url('dashboard') ?>"><?= esc(business_name()) ?></a>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= site_url('dashboard') ?>" class="nav-link">Dashboard</a>
            <?php if (in_array($user['role'] ?? '', ['admin', 'staff'], true)) : ?>
                <a href="<?= site_url('leads') ?>" class="nav-link">Leads</a>
            <?php endif; ?>
            <?php if (($user['role'] ?? '') === 'admin') : ?>
                <a href="<?= site_url('admin/users') ?>" class="nav-link">Users</a>
                <a href="<?= site_url('admin/settings') ?>" class="nav-link">Settings</a>
            <?php endif; ?>
            <span class="text-muted small d-none d-sm-inline"><?= esc($user['email'] ?? '') ?></span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary btn-sm">Log out</a>
        </div>
    </div>
</nav>
