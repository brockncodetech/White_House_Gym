<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['trainer', 'admin']);
$pageTitle = 'Trainer Members';
$members = db_all('SELECT m.full_name, m.member_code, m.status, m.expiration_date, p.name AS plan_name FROM members m LEFT JOIN membership_plans p ON p.id = m.membership_plan_id WHERE m.deleted_at IS NULL ORDER BY m.full_name ASC LIMIT 100');
require_once __DIR__ . '/../includes/header.php';
?>
<main class="section-block section-block--luxury">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="content-panel animate-in">
                    <div class="eyebrow mb-2">Members</div>
                    <h1 class="section-title mb-3">Member list for coaching.</h1>
                    <div class="table-responsive">
                        <table class="table dashboard-table align-middle mb-0">
                            <thead><tr><th>Name</th><th>Plan</th><th>Status</th><th>Expiry</th></tr></thead>
                            <tbody>
                                <?php foreach ($members as $member) : ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($member['full_name']) ?></div>
                                            <div class="small text-white-50"><?= e($member['member_code']) ?></div>
                                        </td>
                                        <td><?= e($member['plan_name'] ?? 'Unassigned') ?></td>
                                        <td><span class="badge <?= e(status_badge_class((string) $member['status'])) ?>"><?= e(ucfirst((string) $member['status'])) ?></span></td>
                                        <td><?= e(format_date($member['expiration_date'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$members) : ?><tr><td colspan="4" class="text-center text-white-50 py-4">No members found.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
