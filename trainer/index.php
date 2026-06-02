<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['trainer', 'admin']);
$pageTitle = 'Trainer Area';

$progressStats = db_one('SELECT COUNT(*) AS total_entries, COUNT(DISTINCT member_id) AS active_members FROM fitness_progress') ?? ['total_entries' => 0, 'active_members' => 0];
$recentProgress = db_all('SELECT fp.record_date, fp.weight_kg, fp.body_fat_percentage, fp.notes, m.full_name FROM fitness_progress fp INNER JOIN members m ON m.id = fp.member_id ORDER BY fp.record_date DESC, fp.id DESC LIMIT 5');

require_once __DIR__ . '/../includes/header.php';
?>
<main class="section-block section-block--luxury">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="content-panel animate-in mb-4">
                    <div class="eyebrow mb-2">Trainer</div>
                    <h1 class="section-title mb-3">Training operations.</h1>
                    <p class="section-copy">Track progress, record assessments, and manage member coaching notes from one workspace.</p>
                    <div class="page-actions mt-4">
                        <div class="page-actions__group">
                            <a class="btn btn-gold" href="<?= e(base_url('trainer/progress.php')) ?>">Record Progress</a>
                            <a class="btn btn-outline-light" href="<?= e(base_url('trainer/members.php')) ?>">Members</a>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6"><div class="dashboard-metric"><div class="dashboard-metric__label">Progress Entries</div><div class="dashboard-metric__value"><?= e((string) ($progressStats['total_entries'] ?? 0)) ?></div></div></div>
                    <div class="col-md-6"><div class="dashboard-metric"><div class="dashboard-metric__label">Members Tracked</div><div class="dashboard-metric__value"><?= e((string) ($progressStats['active_members'] ?? 0)) ?></div></div></div>
                </div>

                <div class="content-panel animate-in">
                    <h2 class="h4 mb-3">Recent Progress</h2>
                    <div class="table-responsive">
                        <table class="table dashboard-table align-middle mb-0">
                            <thead><tr><th>Member</th><th>Date</th><th>Weight</th><th>Body Fat</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentProgress as $progress) : ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($progress['full_name']) ?></td>
                                        <td><?= e(format_date($progress['record_date'])) ?></td>
                                        <td><?= e($progress['weight_kg'] !== null ? number_format((float) $progress['weight_kg'], 1) . ' kg' : '-') ?></td>
                                        <td><?= e($progress['body_fat_percentage'] !== null ? number_format((float) $progress['body_fat_percentage'], 1) . '%' : '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$recentProgress) : ?><tr><td colspan="4" class="text-center text-white-50 py-4">No progress records yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
