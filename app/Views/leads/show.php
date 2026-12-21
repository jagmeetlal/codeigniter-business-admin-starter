<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<?php
$statusBadges = [
    'new'       => 'text-bg-primary',
    'contacted' => 'text-bg-info',
    'qualified' => 'text-bg-warning',
    'won'       => 'text-bg-success',
    'lost'      => 'text-bg-secondary',
];
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <a href="<?= site_url('leads') ?>" class="text-decoration-none small">← Back to leads</a>
            <h1 class="h4 mb-0 mt-1">
                <?= esc($lead['name']) ?>
                <span class="badge <?= esc($statusBadges[$lead['status']] ?? 'text-bg-secondary') ?> align-middle">
                    <?= esc($lead['status']) ?>
                </span>
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('leads/' . $lead['id'] . '/edit') ?>" class="btn btn-outline-primary">Edit</a>
            <?php if (($user['role'] ?? '') === 'admin') : ?>
                <form method="post" action="<?= site_url('leads/' . $lead['id'] . '/delete') ?>"
                      onsubmit="return confirm('Delete this lead and its notes? This cannot be undone.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (! empty($success)) : ?>
        <div class="alert alert-success" role="alert"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if (! empty($error)) : ?>
        <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <?php if (! empty($errors)) : ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-semibold">Lead details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= esc($lead['email'] ?? '—') ?></dd>
                        <dt class="col-sm-4">Phone</dt>
                        <dd class="col-sm-8"><?= esc($lead['phone'] ?? '—') ?></dd>
                        <dt class="col-sm-4">Source</dt>
                        <dd class="col-sm-8"><?= esc($lead['source'] ?? '—') ?></dd>
                        <dt class="col-sm-4">Assigned to</dt>
                        <dd class="col-sm-8"><?= esc($lead['assigned_to_name'] ?? 'Unassigned') ?></dd>
                        <dt class="col-sm-4">Created by</dt>
                        <dd class="col-sm-8"><?= esc($lead['created_by_name'] ?? '—') ?></dd>
                        <dt class="col-sm-4">Created</dt>
                        <dd class="col-sm-8"><?= esc(substr((string) $lead['created_at'], 0, 16)) ?></dd>
                        <dt class="col-sm-4">Updated</dt>
                        <dd class="col-sm-8"><?= esc(substr((string) $lead['updated_at'], 0, 16)) ?></dd>
                    </dl>
                    <?php if (! empty($lead['notes'])) : ?>
                        <hr>
                        <div class="fw-semibold small text-uppercase text-muted mb-1">Notes</div>
                        <p class="mb-0"><?= nl2br(esc($lead['notes'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">Change status</div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('leads/' . $lead['id'] . '/status') ?>"
                          class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <select class="form-select" name="status" aria-label="Lead status">
                            <?php foreach ($statuses as $status) : ?>
                                <option value="<?= esc($status) ?>" <?= $lead['status'] === $status ? 'selected' : '' ?>>
                                    <?= esc(ucfirst($status)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">Notes timeline</div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('leads/' . $lead['id'] . '/notes') ?>" class="mb-4">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label for="note" class="form-label">Add a note</label>
                            <textarea class="form-control" id="note" name="note" rows="3" maxlength="2000"
                                      placeholder="Call summary, next step, follow-up date…"><?= esc(old('note')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Add note</button>
                    </form>

                    <?php if ($notes === []) : ?>
                        <p class="text-muted mb-0">No notes yet.</p>
                    <?php endif; ?>

                    <?php foreach ($notes as $note) : ?>
                        <div class="border-start border-3 ps-3 pb-3 mb-3">
                            <div class="small text-muted">
                                <?= esc($note['user_name'] ?? 'Unknown user') ?> ·
                                <?= esc(substr((string) $note['created_at'], 0, 16)) ?>
                            </div>
                            <p class="mb-0"><?= nl2br(esc($note['note'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
