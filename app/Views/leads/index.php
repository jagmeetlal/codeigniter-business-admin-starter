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
$hasFilters = $filters['q'] !== '' || $filters['status'] !== '' || $filters['assigned_to'] !== '';
$exportQuery = http_build_query(array_filter($filters, static fn ($value) => $value !== ''));
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h1 class="h4 mb-0">Leads</h1>
        <div class="d-flex gap-2">
            <a href="<?= site_url('leads/export') . ($exportQuery !== '' ? '?' . $exportQuery : '') ?>"
               class="btn btn-outline-secondary">Export CSV</a>
            <a href="<?= site_url('leads/new') ?>" class="btn btn-primary">New lead</a>
        </div>
    </div>

    <?php if (! empty($success)) : ?>
        <div class="alert alert-success" role="alert"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if (! empty($error)) : ?>
        <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('leads') ?>" class="row g-2 mb-3">
        <div class="col-12 col-md-4">
            <input type="search" class="form-control" name="q" value="<?= esc($filters['q']) ?>"
                   placeholder="Search name, email or phone" aria-label="Search leads">
        </div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $status) : ?>
                    <option value="<?= esc($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>>
                        <?= esc(ucfirst($status)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select class="form-select" name="assigned_to" aria-label="Filter by assignee">
                <option value="">All assignees</option>
                <option value="unassigned" <?= $filters['assigned_to'] === 'unassigned' ? 'selected' : '' ?>>Unassigned</option>
                <?php foreach ($assignees as $assignee) : ?>
                    <option value="<?= esc((string) $assignee['id']) ?>"
                        <?= $filters['assigned_to'] === (string) $assignee['id'] ? 'selected' : '' ?>>
                        <?= esc($assignee['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            <?php if ($hasFilters) : ?>
                <a href="<?= site_url('leads') ?>" class="btn btn-outline-secondary">Clear</a>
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
                        <th scope="col">Phone</th>
                        <th scope="col">Source</th>
                        <th scope="col">Status</th>
                        <th scope="col">Assigned to</th>
                        <th scope="col">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($leads === []) : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No leads found.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($leads as $lead) : ?>
                        <tr>
                            <td>
                                <a href="<?= site_url('leads/' . $lead['id']) ?>"><?= esc($lead['name']) ?></a>
                            </td>
                            <td><?= esc($lead['email'] ?? '—') ?></td>
                            <td><?= esc($lead['phone'] ?? '—') ?></td>
                            <td><?= esc($lead['source'] ?? '—') ?></td>
                            <td>
                                <span class="badge <?= esc($statusBadges[$lead['status']] ?? 'text-bg-secondary') ?>">
                                    <?= esc($lead['status']) ?>
                                </span>
                            </td>
                            <td><?= esc($lead['assigned_to_name'] ?? 'Unassigned') ?></td>
                            <td><?= esc(substr((string) $lead['created_at'], 0, 10)) ?></td>
                            <td class="text-end">
                                <a href="<?= site_url('leads/' . $lead['id']) ?>"
                                   class="btn btn-outline-secondary btn-sm">View</a>
                                <a href="<?= site_url('leads/' . $lead['id'] . '/edit') ?>"
                                   class="btn btn-outline-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($pager !== null) : ?>
        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
    <?php endif; ?>
</main>
<?= $this->endSection() ?>
