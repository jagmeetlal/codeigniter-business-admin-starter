<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1"><?= esc(business_name()) ?></h1>
                    <p class="text-muted mb-4">Sign in to your account</p>

                    <?php if (! empty($error)) : ?>
                        <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
                    <?php endif; ?>

                    <?php if (! empty($success)) : ?>
                        <div class="alert alert-success" role="alert"><?= esc($success) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= site_url('login') ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc($email ?? '') ?>" autocomplete="email" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="current-password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Sign in</button>
                    </form>

                    <div class="d-flex justify-content-between small mt-3">
                        <a href="<?= site_url('register') ?>">Create account</a>
                        <a href="<?= site_url('forgot-password') ?>">Forgot password?</a>
                    </div>

                    <div class="alert alert-warning mt-4 mb-0 small" role="note">
                        <strong>Demo logins:</strong> admin@example.com / admin123 · staff@example.com / staff123 · customer@example.com / customer123<br>
                        Demo only — change or remove these accounts before production.
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
