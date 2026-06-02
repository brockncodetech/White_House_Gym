<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['member', 'admin']);
$pageTitle = 'My Attendance';
$attendance = auth_id() ? db_all('SELECT check_in_at, check_out_at, method FROM attendance WHERE member_id = :member_id ORDER BY check_in_at DESC LIMIT 20', ['member_id' => auth_id()]) : [];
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
                    <div class="eyebrow mb-2">Attendance</div>
                    <h1 class="section-title mb-3">Your visit history.</h1>
                    <div class="table-responsive">
                        <table class="table dashboard-table align-middle mb-0">
                            <thead><tr><th>Check-in</th><th>Check-out</th><th>Method</th></tr></thead>
                            <tbody>
                                <?php foreach ($attendance as $entry) : ?>
                                    <tr>
                                        <td data-label="Check-in"><?= e(format_date($entry['check_in_at'], 'd M Y H:i')) ?></td>
                                        <td data-label="Check-out"><?= e($entry['check_out_at'] ? format_date($entry['check_out_at'], 'd M Y H:i') : 'Open') ?></td>
                                        <td data-label="Method"><?= e(strtoupper((string) $entry['method'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$attendance) : ?><tr><td colspan="3" class="text-center text-white-50 py-4">No attendance records yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
