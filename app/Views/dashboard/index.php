<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Business Admin Starter</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-sm-inline"><?= esc($user['email']) ?></span>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary btn-sm">Log out</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4">Welcome, <?= esc($user['name']) ?></h1>
                    <p class="text-muted">You are signed in to the dashboard. This is the v0.1 placeholder — leads CRM, user management and settings arrive in later releases.</p>

                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9"><?= esc($user['name']) ?></dd>

                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><?= esc($user['email']) ?></dd>

                        <dt class="col-sm-3">Role</dt>
                        <dd class="col-sm-9"><span class="badge text-bg-primary"><?= esc($user['role']) ?></span></dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9"><span class="badge text-bg-success"><?= esc($user['status']) ?></span></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
