<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<?php $isEdit = $lead !== null; ?>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4"><?= $isEdit ? 'Edit lead' : 'New lead' ?></h1>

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
                          action="<?= $isEdit ? site_url('leads/' . $lead['id'] . '/edit') : site_url('leads') ?>"
                          novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" maxlength="120"
                                   value="<?= esc(old('name', $lead['name'] ?? '')) ?>" required autofocus>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= esc(old('email', $lead['email'] ?? '')) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" maxlength="30"
                                       value="<?= esc(old('phone', $lead['phone'] ?? '')) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="source" class="form-label">Source</label>
                                <select class="form-select" id="source" name="source">
                                    <option value="">—</option>
                                    <?php foreach ($sources as $source) : ?>
                                        <option value="<?= esc($source) ?>"
                                            <?= old('source', $lead['source'] ?? '') === $source ? 'selected' : '' ?>>
                                            <?= esc($source) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach ($statuses as $status) : ?>
                                        <option value="<?= esc($status) ?>"
                                            <?= old('status', $lead['status'] ?? 'new') === $status ? 'selected' : '' ?>>
                                            <?= esc(ucfirst($status)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="assigned_to" class="form-label">Assigned to</label>
                                <select class="form-select" id="assigned_to" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    <?php foreach ($assignees as $assignee) : ?>
                                        <option value="<?= esc((string) $assignee['id']) ?>"
                                            <?= (string) old('assigned_to', $lead['assigned_to'] ?? '') === (string) $assignee['id'] ? 'selected' : '' ?>>
                                            <?= esc($assignee['name']) ?> (<?= esc($assignee['role']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                      placeholder="Anything worth remembering about this lead"><?= esc(old('notes', $lead['notes'] ?? '')) ?></textarea>
                            <div class="form-text">For a running history, use the notes timeline on the lead page.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create lead' ?></button>
                            <a href="<?= $isEdit ? site_url('leads/' . $lead['id']) : site_url('leads') ?>"
                               class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
