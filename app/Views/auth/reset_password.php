<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Reset password</h1>
                    <p class="text-muted mb-4">Choose a new password for your account.</p>

                    <?php if (empty($valid)) : ?>
                        <div class="alert alert-danger" role="alert">
                            This password reset link is invalid, expired, or already used.
                        </div>
                        <a href="<?= site_url('forgot-password') ?>" class="btn btn-primary w-100">Request a new reset link</a>
                    <?php else : ?>
                        <?php if (! empty($errors)) : ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $error) : ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= site_url('reset-password/' . $token) ?>" novalidate>
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="password" class="form-label">New password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       autocomplete="new-password" minlength="8" required autofocus>
                                <div class="form-text">At least 8 characters.</div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirm new password</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                       autocomplete="new-password" minlength="8" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Update password</button>
                        </form>
                    <?php endif; ?>

                    <p class="text-muted small mt-4 mb-0 text-center">
                        <a href="<?= site_url('login') ?>">Back to sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
