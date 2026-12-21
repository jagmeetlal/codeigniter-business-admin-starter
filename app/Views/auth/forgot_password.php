<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Forgot password</h1>
                    <p class="text-muted mb-4">Enter your email and we will send you a password reset link.</p>

                    <?php if (! empty($message)) : ?>
                        <div class="alert alert-info" role="alert"><?= esc($message) ?></div>
                    <?php endif; ?>

                    <?php if (! empty($devResetLink)) : ?>
                        <div class="alert alert-warning small" role="note">
                            <strong>Development only:</strong> email is not configured locally, so here is your reset link (this is never shown in production):<br>
                            <a href="<?= esc($devResetLink) ?>"><?= esc($devResetLink) ?></a>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= site_url('forgot-password') ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc($email ?? '') ?>" autocomplete="email" required autofocus>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Send reset link</button>
                    </form>

                    <p class="text-muted small mt-4 mb-0 text-center">
                        Remembered it? <a href="<?= site_url('login') ?>">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
