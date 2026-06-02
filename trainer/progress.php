<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['trainer', 'admin']);
$pageTitle = 'Progress';
$members = db_all('SELECT id, full_name, member_code FROM members WHERE deleted_at IS NULL AND status = :status ORDER BY full_name ASC', ['status' => 'active']);

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $memberId = (int) input('member_id', 0);
    $recordDate = trim((string) input('record_date', date('Y-m-d')));
    $weight = trim((string) input('weight_kg', ''));
    $bodyFat = trim((string) input('body_fat_percentage', ''));
    $notes = trim((string) input('notes', ''));

    if ($memberId <= 0) {
        flash('error', 'Please select a member.');
    } else {
        db_run(
            'INSERT INTO fitness_progress (member_id, trainer_id, record_date, weight_kg, body_fat_percentage, notes, created_at, updated_at) VALUES (:member_id, :trainer_id, :record_date, :weight_kg, :body_fat_percentage, :notes, NOW(), NOW())',
            [
                'member_id' => $memberId,
                'trainer_id' => auth_role() === 'trainer' ? auth_id() : null,
                'record_date' => $recordDate,
                'weight_kg' => $weight !== '' ? (float) $weight : null,
                'body_fat_percentage' => $bodyFat !== '' ? (float) $bodyFat : null,
                'notes' => $notes !== '' ? $notes : null,
            ]
        );

        unset($_SESSION['_old']);
        flash('success', 'Progress record added successfully.');
        redirect('trainer/progress.php');
    }
}

$records = db_all('SELECT fp.record_date, fp.weight_kg, fp.body_fat_percentage, fp.notes, m.full_name, m.member_code FROM fitness_progress fp INNER JOIN members m ON m.id = fp.member_id ORDER BY fp.record_date DESC, fp.id DESC LIMIT 25');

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
                    <div class="eyebrow mb-2">Progress</div>
                    <h1 class="section-title mb-3">Fitness tracking.</h1>
                    <p class="section-copy">Capture assessment data and coaching notes for member progression.</p>
                </div>

                <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

                <div class="row g-4 mb-4">
                    <div class="col-lg-5">
                        <div class="content-panel animate-in h-100">
                            <h2 class="h4 mb-3">Add Progress Record</h2>
                            <form method="post" data-validate="true" novalidate>
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label class="form-label">Member</label>
                                    <select name="member_id" class="form-select form-select-lg" required>
                                        <option value="">Select member</option>
                                        <?php foreach ($members as $member) : ?>
                                            <option value="<?= e((string) $member['id']) ?>"><?= e($member['full_name']) ?> (<?= e($member['member_code']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Record Date</label>
                                    <input type="date" name="record_date" value="<?= e(date('Y-m-d')) ?>" class="form-control form-control-lg glass-input" required>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Weight (kg)</label><input type="number" step="0.1" name="weight_kg" class="form-control form-control-lg glass-input"></div>
                                    <div class="col-md-6"><label class="form-label">Body Fat %</label><input type="number" step="0.1" name="body_fat_percentage" class="form-control form-control-lg glass-input"></div>
                                </div>
                                <div class="mb-3 mt-3">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control form-control-lg glass-textarea" rows="4"></textarea>
                                </div>
                                <button class="btn btn-gold btn-lg w-100">Save Progress</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="content-panel animate-in h-100">
                            <h2 class="h4 mb-3">Recent Records</h2>
                            <div class="table-responsive">
                                <table class="table dashboard-table align-middle mb-0">
                                    <thead><tr><th>Member</th><th>Date</th><th>Weight</th><th>Body Fat</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($records as $record) : ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold"><?= e($record['full_name']) ?></div>
                                                    <div class="small text-white-50"><?= e($record['member_code']) ?></div>
                                                </td>
                                                <td><?= e(format_date($record['record_date'])) ?></td>
                                                <td><?= e($record['weight_kg'] !== null ? number_format((float) $record['weight_kg'], 1) . ' kg' : '-') ?></td>
                                                <td><?= e($record['body_fat_percentage'] !== null ? number_format((float) $record['body_fat_percentage'], 1) . '%' : '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (!$records) : ?><tr><td colspan="4" class="text-center text-white-50 py-4">No progress records yet.</td></tr><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
