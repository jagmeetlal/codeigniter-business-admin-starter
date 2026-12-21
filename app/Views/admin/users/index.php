<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h1 class="h4 mb-0">Users</h1>
        <a href="<?= site_url('admin/users/new') ?>" class="btn btn-primary">New user</a>
    </div>

    <?php if (! empty($success)) : ?>
        <div class="alert alert-success" role="alert"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if (! empty($error)) : ?>
        <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('admin/users') ?>" class="row g-2 mb-3">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <input type="search" class="form-control" name="q" value="<?= esc($search) ?>"
                   placeholder="Search by name or email" aria-label="Search users">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Search</button>
            <?php if ($search !== '') : ?>
                <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users === []) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($users as $listedUser) : ?>
                        <tr>
                            <td>
                                <?= esc($listedUser['name']) ?>
                                <?php if ((int) $listedUser['id'] === (int) $user['id']) : ?>
                                    <span class="badge text-bg-secondary">You</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($listedUser['email']) ?></td>
                            <td><span class="badge text-bg-primary"><?= esc($listedUser['role']) ?></span></td>
                            <td>
                                <?php if ($listedUser['status'] === 'active') : ?>
                                    <span class="badge text-bg-success">active</span>
                                <?php else : ?>
                                    <span class="badge text-bg-secondary">inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc(date('Y-m-d', strtotime((string) $listedUser['created_at']))) ?></td>
                            <td class="text-end">
                                <a href="<?= site_url('admin/users/' . $listedUser['id'] . '/edit') ?>"
                                   class="btn btn-outline-primary btn-sm">Edit</a>
                                <?php if ($listedUser['status'] === 'active') : ?>
                                    <form method="post" action="<?= site_url('admin/users/' . $listedUser['id'] . '/deactivate') ?>"
                                          class="d-inline" onsubmit="return confirm('Deactivate this user? They will no longer be able to sign in.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Deactivate</button>
                                    </form>
                                <?php else : ?>
                                    <form method="post" action="<?= site_url('admin/users/' . $listedUser['id'] . '/activate') ?>"
                                          class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-success btn-sm">Activate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
