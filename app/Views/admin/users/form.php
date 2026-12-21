<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<?php $isEdit = $targetUser !== null; ?>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4"><?= $isEdit ? 'Edit user' : 'New user' ?></h1>

                    <?php if (! empty($errors)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post"
                          action="<?= $isEdit ? site_url('admin/users/' . $targetUser['id'] . '/edit') : site_url('admin/users') ?>"
                          novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= esc(old('name', $targetUser['name'] ?? '')) ?>" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc(old('email', $targetUser['email'] ?? '')) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <?php foreach (['admin', 'staff', 'customer'] as $role) : ?>
                                        <option value="<?= $role ?>"
                                            <?= old('role', $targetUser['role'] ?? 'customer') === $role ? 'selected' : '' ?>>
                                            <?= ucfirst($role) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach (['active', 'inactive'] as $status) : ?>
                                        <option value="<?= $status ?>"
                                            <?= old('status', $targetUser['status'] ?? 'active') === $status ? 'selected' : '' ?>>
                                            <?= ucfirst($status) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <?= $isEdit ? 'New password (leave blank to keep current)' : 'Password' ?>
                            </label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password" minlength="8" <?= $isEdit ? '' : 'required' ?>>
                            <div class="form-text">At least 8 characters.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Confirm password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   autocomplete="new-password" minlength="8" <?= $isEdit ? '' : 'required' ?>>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create user' ?></button>
                            <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
