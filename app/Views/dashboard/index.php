<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= view('partials/nav', ['user' => $user]) ?>

<main class="container py-4">
    <h1 class="h4 mb-1">Welcome, <?= esc($user['name']) ?></h1>
    <p class="text-muted mb-4">
        <?= esc($user['email']) ?> ·
        <span class="badge text-bg-primary"><?= esc($user['role']) ?></span>
        <span class="badge text-bg-success"><?= esc($user['status']) ?></span>
    </p>

    <?php if ($stats !== null) : ?>
        <div class="row g-3 mb-4">
            <?php
            $cards = [
                ['label' => 'Total users', 'value' => $stats['total']],
                ['label' => 'Active users', 'value' => $stats['active']],
                ['label' => 'New users (7 days)', 'value' => $stats['new_7_days']],
                ['label' => 'New users (30 days)', 'value' => $stats['new_30_days']],
                ['label' => 'Admins', 'value' => $stats['admins']],
                ['label' => 'Staff', 'value' => $stats['staff']],
                ['label' => 'Customers', 'value' => $stats['customers']],
                ['label' => 'Inactive users', 'value' => $stats['inactive']],
            ];
            ?>
            <?php foreach ($cards as $card) : ?>
                <div class="col-6 col-md-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="text-muted small text-uppercase"><?= esc($card['label']) ?></div>
                            <div class="fs-3 fw-semibold"><?= esc((string) $card['value']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($leadStats !== null) : ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h2 class="h5 mb-0">Leads</h2>
                <a href="<?= site_url('leads') ?>" class="btn btn-outline-primary btn-sm">Open leads CRM</a>
            </div>
            <div class="row g-3 mb-4">
                <?php
                $leadCards = [
                    ['label' => 'Total leads', 'value' => $leadStats['total']],
                    ['label' => 'New leads', 'value' => $leadStats['new']],
                    ['label' => 'Won leads', 'value' => $leadStats['won']],
                ];
                ?>
                <?php foreach ($leadCards as $card) : ?>
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase"><?= esc($card['label']) ?></div>
                                <div class="fs-3 fw-semibold"><?= esc((string) $card['value']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="col-6 col-md-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="text-muted small text-uppercase mb-2">Leads by status</div>
                            <?php
                            $leadStatusBadges = [
                                'new'       => 'text-bg-primary',
                                'contacted' => 'text-bg-info',
                                'qualified' => 'text-bg-warning',
                                'won'       => 'text-bg-success',
                                'lost'      => 'text-bg-secondary',
                            ];
                            ?>
                            <?php foreach ($leadStats['by_status'] as $leadStatus => $leadCount) : ?>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge <?= esc($leadStatusBadges[$leadStatus] ?? 'text-bg-secondary') ?>">
                                        <?= esc($leadStatus) ?>
                                    </span>
                                    <span class="fw-semibold"><?= esc((string) $leadCount) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">Recent users</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentUsers === []) : ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No users yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($recentUsers as $recentUser) : ?>
                            <tr>
                                <td><?= esc($recentUser['name']) ?></td>
                                <td><?= esc($recentUser['email']) ?></td>
                                <td><span class="badge text-bg-primary"><?= esc($recentUser['role']) ?></span></td>
                                <td>
                                    <span class="badge <?= $recentUser['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                        <?= esc($recentUser['status']) ?>
                                    </span>
                                </td>
                                <td><?= esc(substr((string) $recentUser['created_at'], 0, 10)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="h5">Your account</h2>
                        <p class="text-muted mb-0">
                            You are signed in as a customer. More customer features arrive in later releases.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>
<?= $this->endSection() ?>
