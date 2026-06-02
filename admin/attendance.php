<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Attendance';

if (is_post()) {
    verify_csrf_token();

    if (input('action') === 'checkin') {
        $member = find_member_by_identifier((string) input('identifier', ''));

        if (!$member) {
            flash('error', 'Member not found.');
        } else {
            $result = record_attendance_check_in((int) $member['id'], (string) input('method', 'manual'), auth_id(), trim((string) input('notes', '')));
            flash('success', $result['message']);
        }
    }

    if (input('action') === 'checkout') {
        $result = record_attendance_check_out((int) input('attendance_id', 0), auth_id());
        flash($result['ok'] ? 'success' : 'error', $result['message']);
    }

    unset($_SESSION['_old']);
    redirect('admin/attendance.php');
}

$todayAttendance = db_all(
    'SELECT a.id, a.check_in_at, a.check_out_at, a.method, a.notes, m.full_name, m.member_code
     FROM attendance a
     INNER JOIN members m ON m.id = a.member_id
     WHERE DATE(a.check_in_at) = CURDATE()
     ORDER BY a.check_in_at DESC'
);

$recentAttendance = db_all(
    'SELECT a.id, a.check_in_at, a.check_out_at, a.method, m.full_name, m.member_code
     FROM attendance a
     INNER JOIN members m ON m.id = a.member_id
     ORDER BY a.check_in_at DESC
     LIMIT 25'
);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="panel-card animate-in mb-4">
                    <div class="eyebrow mb-2">Attendance</div>
                    <h1 class="section-title mb-0">Member check-in operations.</h1>
                </div>

                <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

                <div class="row g-4 mb-4">
                    <div class="col-lg-5">
                        <div class="panel-card animate-in h-100">
                            <h2 class="h4 mb-3">Quick Check-in</h2>
                            <form method="post" data-validate="true" novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="checkin">
                                <div class="mb-3">
                                    <label class="form-label">Member Code / Email / ID</label>
                                    <input type="text" name="identifier" class="form-control form-control-lg" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Method</label>
                                    <select name="method" class="form-select form-select-lg">
                                        <option value="manual">Manual</option>
                                        <option value="qr">QR</option>
                                        <option value="nfc">NFC</option>
                                        <option value="app">App</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control form-control-lg" rows="4"></textarea>
                                </div>
                                <button class="btn btn-gold btn-lg w-100">Record Check-in</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="panel-card animate-in h-100">
                            <h2 class="h4 mb-3">Today's Activity</h2>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle luxury-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Member</th>
                                            <th>Time</th>
                                            <th>Method</th>
                                            <th>Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($todayAttendance as $entry) : ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold"><?= e($entry['full_name']) ?></div>
                                                    <div class="small text-white-50"><?= e($entry['member_code']) ?></div>
                                                </td>
                                                <td><?= e(date('H:i', strtotime($entry['check_in_at']))) ?></td>
                                                <td><?= e(strtoupper($entry['method'])) ?></td>
                                                <td><span class="badge <?= e($entry['check_out_at'] ? 'bg-success' : 'bg-warning text-dark') ?>"><?= e($entry['check_out_at'] ? 'Closed' : 'Open') ?></span></td>
                                                <td class="text-end">
                                                    <?php if (!$entry['check_out_at']) : ?>
                                                        <form method="post" class="d-inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="action" value="checkout">
                                                            <input type="hidden" name="attendance_id" value="<?= e((string) $entry['id']) ?>">
                                                            <button class="btn btn-sm btn-outline-light">Check Out</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (!$todayAttendance) : ?>
                                            <tr><td colspan="5" class="text-center text-white-50 py-4">No attendance recorded today.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-card animate-in">
                    <h2 class="h4 mb-3">Recent Attendance</h2>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle luxury-table mb-0">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAttendance as $entry) : ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($entry['full_name']) ?></div>
                                            <div class="small text-white-50"><?= e($entry['member_code']) ?></div>
                                        </td>
                                        <td><?= e(format_date($entry['check_in_at'], 'd M Y H:i')) ?></td>
                                        <td><?= e($entry['check_out_at'] ? format_date($entry['check_out_at'], 'd M Y H:i') : 'Open') ?></td>
                                        <td><?= e(strtoupper($entry['method'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$recentAttendance) : ?>
                                    <tr><td colspan="4" class="text-center text-white-50 py-4">No recent attendance records.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
