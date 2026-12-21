<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1"><?= esc(business_name()) ?></h1>
                    <p class="text-muted mb-4">Create your account</p>

                    <?php if (! empty($errors)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= site_url('register') ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= esc(old('name')) ?>" autocomplete="name" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc(old('email')) ?>" autocomplete="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password" minlength="8" required>
                            <div class="form-text">At least 8 characters.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Confirm password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   autocomplete="new-password" minlength="8" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Create account</button>
                    </form>

                    <p class="text-muted small mt-4 mb-0 text-center">
                        Already have an account? <a href="<?= site_url('login') ?>">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
