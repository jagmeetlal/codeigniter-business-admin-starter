<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h1 class="h4">403 — Access denied</h1>
                    <p class="text-muted">This area is for administrators only. Your account does not have permission to view it.</p>
                    <a href="<?= site_url('dashboard') ?>" class="btn btn-primary">Back to dashboard</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
