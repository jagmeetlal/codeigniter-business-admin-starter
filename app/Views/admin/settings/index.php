<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<main class="container py-4">
    <h1 class="h4 mb-3">Business settings</h1>

    <?php if (! empty($success)) : ?>
        <div class="alert alert-success" role="alert"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if (! empty($errors)) : ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="post" action="<?= site_url('admin/settings') ?>">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="business_name" class="form-label">Business name</label>
                            <input type="text" class="form-control" id="business_name" name="business_name"
                                   value="<?= esc($settings['business_name'] ?? '') ?>" maxlength="120" required>
                            <div class="form-text">Shown in the header, page titles and sign-in pages.</div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="business_email" class="form-label">Business email</label>
                                <input type="email" class="form-control" id="business_email" name="business_email"
                                       value="<?= esc($settings['business_email'] ?? '') ?>" maxlength="191">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="business_phone" class="form-label">Business phone</label>
                                <input type="text" class="form-control" id="business_phone" name="business_phone"
                                       value="<?= esc($settings['business_phone'] ?? '') ?>" maxlength="30">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="business_address" class="form-label">Business address</label>
                            <input type="text" class="form-control" id="business_address" name="business_address"
                                   value="<?= esc($settings['business_address'] ?? '') ?>" maxlength="255">
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="timezone" class="form-label">Timezone</label>
                                <select class="form-select" id="timezone" name="timezone">
                                    <?php foreach ($timezones as $timezone) : ?>
                                        <option value="<?= esc($timezone) ?>" <?= ($settings['timezone'] ?? '') === $timezone ? 'selected' : '' ?>>
                                            <?= esc($timezone) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="currency" class="form-label">Currency</label>
                                <select class="form-select" id="currency" name="currency">
                                    <?php foreach ($currencies as $currency) : ?>
                                        <option value="<?= esc($currency) ?>" <?= ($settings['currency'] ?? '') === $currency ? 'selected' : '' ?>>
                                            <?= esc($currency) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Save settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
