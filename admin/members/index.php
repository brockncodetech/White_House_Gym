<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Members';

$search = trim((string) input('search', ''));
$status = trim((string) input('status', ''));
$planId = trim((string) input('plan_id', ''));

$conditions = ['m.deleted_at IS NULL'];
$params = [];

if ($search !== '') {
    $conditions[] = '(m.full_name LIKE :search OR m.email LIKE :search OR m.member_code LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($status !== '') {
    $conditions[] = 'm.status = :status';
    $params['status'] = $status;
}

if ($planId !== '') {
    $conditions[] = 'm.membership_plan_id = :plan_id';
    $params['plan_id'] = (int) $planId;
}

$members = db_all(
    'SELECT m.id, m.full_name, m.email, m.member_code, m.status, m.join_date, m.expiration_date, m.created_at, p.name AS plan_name
     FROM members m
     LEFT JOIN membership_plans p ON p.id = m.membership_plan_id
     WHERE ' . implode(' AND ', $conditions) . '
     ORDER BY m.created_at DESC',
    $params
);

$plans = db_all('SELECT id, name FROM membership_plans ORDER BY is_featured DESC, name ASC');

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../../includes/sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="panel-card animate-in mb-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                        <div>
                            <div class="eyebrow mb-2">Members</div>
                            <h1 class="section-title mb-0">Member management.</h1>
                        </div>
                        <a class="btn btn-gold" href="<?= e(base_url('admin/members/create.php')) ?>">Add Member</a>
                    </div>
                </div>

                <div class="panel-card mb-4">
                    <form class="row g-3 align-items-end" method="get">
                        <div class="col-lg-5">
                            <label class="form-label">Search</label>
                            <input type="search" name="search" value="<?= e($search) ?>" class="form-control form-control-lg" placeholder="Name, email, or member code">
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-lg">
                                <option value="">All</option>
                                <?php foreach (['pending', 'active', 'suspended', 'expired'] as $option) : ?>
                                    <option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Plan</label>
                            <select name="plan_id" class="form-select form-select-lg">
                                <option value="">All Plans</option>
                                <?php foreach ($plans as $plan) : ?>
                                    <option value="<?= e((string) $plan['id']) ?>" <?= $planId === (string) $plan['id'] ? 'selected' : '' ?>><?= e($plan['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-2 d-grid">
                            <button class="btn btn-outline-light btn-lg">Filter</button>
                        </div>
                    </form>
                </div>

                <div class="panel-card animate-in">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle luxury-table mb-0">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Plan</th>
                                    <th>Status</th>
                                    <th>Join</th>
                                    <th>Expires</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member) : ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($member['full_name']) ?></div>
                                            <div class="small text-white-50"><?= e($member['email']) ?></div>
                                            <div class="small text-gold"><?= e($member['member_code']) ?></div>
                                        </td>
                                        <td><?= e($member['plan_name'] ?? 'No plan') ?></td>
                                        <td><span class="badge <?= e(status_badge_class($member['status'])) ?>"><?= e(ucfirst($member['status'])) ?></span></td>
                                        <td><?= e(format_date($member['join_date'])) ?></td>
                                        <td><?= e(format_date($member['expiration_date'])) ?></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-light" href="<?= e(base_url('admin/members/edit.php?id=' . $member['id'])) ?>">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$members) : ?>
                                    <tr><td colspan="6" class="text-center text-white-50 py-5">No members found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
