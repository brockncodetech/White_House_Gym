<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['member', 'admin']);
$pageTitle = 'Member Workspace';

$member = auth_role() === 'member' ? db_one('SELECT m.*, p.name AS plan_name, p.duration_months, p.price FROM members m LEFT JOIN membership_plans p ON p.id = m.membership_plan_id WHERE m.id = :id AND m.deleted_at IS NULL LIMIT 1', [
    'id' => auth_id(),
]) : null;

$attendanceStats = $member ? db_one('SELECT COUNT(*) AS total_visits, SUM(check_out_at IS NULL) AS open_sessions FROM attendance WHERE member_id = :member_id', [
    'member_id' => (int) $member['id'],
]) : ['total_visits' => 0, 'open_sessions' => 0];

$recentAttendance = $member ? db_all('SELECT check_in_at, check_out_at, method FROM attendance WHERE member_id = :member_id ORDER BY check_in_at DESC LIMIT 5', [
    'member_id' => (int) $member['id'],
]) : [];

$recentPayments = $member ? db_all('SELECT invoice_number, amount, status, paid_at FROM payments WHERE member_id = :member_id ORDER BY created_at DESC LIMIT 5', [
    'member_id' => (int) $member['id'],
]) : [];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="magazine-section" style="padding: 6rem 0;">
    <div class="container-fluid px-lg-5">
        <div class="row g-5">
            <!-- Sidebar panel -->
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/sidebar.php'; ?>
            </div>
            
            <!-- Dashboard content -->
            <div class="col-lg-9">
                <!-- Welcome Banner -->
                <div class="content-panel animate-in mb-4" data-animate="up">
                    <div class="magazine-kicker">Member Workspace</div>
                    <h1 class="magazine-title mb-2">Benvenuto, <?= e(auth_user()['name']) ?></h1>
                    <p class="magazine-copy mb-0">
                        Welcome to your second home. Track your membership, daily attendance, physical biometrics, and billing in one premium private workspace.
                    </p>
                </div>

                <!-- Account Email Verification Alerts -->
                <?php if (!empty($_SESSION['_pending_verification'])) : ?>
                    <div class="content-panel animate-in mb-4" data-animate="scale">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <div class="magazine-kicker">Verify Your Application</div>
                                <p class="mb-0 text-white">Confirm the local email verification link to activate your priority club privileges.</p>
                            </div>
                            <a class="btn btn-gold btn-sm" href="<?= e($_SESSION['_pending_verification']['link']) ?>" data-transition-link>Confirm Email Link</a>
                        </div>
                    </div>
                <?php elseif ($member && empty($member['account_verified_at'])) : ?>
                    <div class="content-panel animate-in mb-4" data-animate="scale">
                        <div class="magazine-kicker">Verification Pending</div>
                        <p class="mb-0 text-muted-custom">Your premium account is currently undergoing staff approval. Please check your inbox or consult the reception concierge for immediate access.</p>
                    </div>
                <?php endif; ?>

                <?php if ($member) : ?>
                <!-- Operational Telemetry Widgets -->
                <div class="row g-3 mb-4 animate-in" data-animate="up">
                    <div class="col-md-4">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Membership Level</div>
                            <div class="dashboard-metric__value" style="font-size: 1.4rem; letter-spacing: 0.05em; font-family: 'Montserrat', sans-serif;">
                                <?= e($member['plan_name'] ?? 'Unassigned') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Attendance Visits</div>
                            <div class="dashboard-metric__value"><?= e((string) ($attendanceStats['total_visits'] ?? 0)) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Active Open Sessions</div>
                            <div class="dashboard-metric__value"><?= e((string) ($attendanceStats['open_sessions'] ?? 0)) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Editorial SVG Telemetry & Biometrics Chart -->
                <div class="chart-widget animate-in" data-animate="up">
                    <div class="chart-widget__header">
                        <div>
                            <span class="magazine-kicker" style="margin-bottom: 0.25rem;">Analytics</span>
                            <h2 class="chart-widget__title">Physical Performance Journey</h2>
                        </div>
                        <span class="service-pill" style="margin-bottom: 0;">Target: <?= e($member['fitness_goal'] ?: 'Transformation') ?></span>
                    </div>
                    
                    <!-- Premium Custom SVG Vector Chart -->
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-8">
                            <div class="chart-widget__canvas-container d-flex align-items-end">
                                <svg viewBox="0 0 500 200" class="w-100 h-100" style="background: rgba(255,255,255,0.015); border: 1px solid var(--border);">
                                    <!-- Grid lines -->
                                    <line x1="50" y1="20" x2="480" y2="20" stroke="rgba(255,255,255,0.04)" stroke-dasharray="4" />
                                    <line x1="50" y1="80" x2="480" y2="80" stroke="rgba(255,255,255,0.04)" stroke-dasharray="4" />
                                    <line x1="50" y1="140" x2="480" y2="140" stroke="rgba(255,255,255,0.04)" stroke-dasharray="4" />
                                    
                                    <!-- Axis labels -->
                                    <text x="15" y="25" fill="rgba(255,255,255,0.3)" font-size="8">100%</text>
                                    <text x="15" y="85" fill="rgba(255,255,255,0.3)" font-size="8">50%</text>
                                    <text x="15" y="145" fill="rgba(255,255,255,0.3)" font-size="8">0%</text>
                                    
                                    <text x="60" y="180" fill="rgba(255,255,255,0.4)" font-size="9">Jan</text>
                                    <text x="140" y="180" fill="rgba(255,255,255,0.4)" font-size="9">Feb</text>
                                    <text x="220" y="180" fill="rgba(255,255,255,0.4)" font-size="9">Mar</text>
                                    <text x="300" y="180" fill="rgba(255,255,255,0.4)" font-size="9">Apr</text>
                                    <text x="380" y="180" fill="rgba(255,255,255,0.4)" font-size="9">May</text>
                                    <text x="460" y="180" fill="rgba(255,255,255,0.4)" font-size="9">Jun</text>

                                    <!-- Fill Gradient -->
                                    <defs>
                                        <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="var(--gold)" stop-opacity="0.25"/>
                                            <stop offset="100%" stop-color="var(--gold)" stop-opacity="0.0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M 60 140 Q 140 100 220 85 T 380 45 T 460 30 L 460 160 L 60 160 Z" fill="url(#chartGrad)" />
                                    
                                    <!-- Performance Path line -->
                                    <path d="M 60 140 Q 140 100 220 85 T 380 45 T 460 30" fill="none" stroke="var(--gold)" stroke-width="2.5" />
                                    
                                    <!-- Dots -->
                                    <circle cx="60" cy="140" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                    <circle cx="140" cy="108" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                    <circle cx="220" cy="85" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                    <circle cx="300" cy="65" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                    <circle cx="380" cy="45" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                    <circle cx="460" cy="30" r="4" fill="#ffffff" stroke="var(--gold)" stroke-width="1.5" />
                                </svg>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <!-- Telemetry list -->
                            <div class="telemetry-grid">
                                <div class="telemetry-node">
                                    <div class="telemetry-node__value"><?= e($member['weight_kg'] ? $member['weight_kg'] . ' kg' : '—') ?></div>
                                    <div class="telemetry-node__label">Target Weight</div>
                                </div>
                                <div class="telemetry-node">
                                    <div class="telemetry-node__value"><?= e($member['height_cm'] ? $member['height_cm'] . ' cm' : '—') ?></div>
                                    <div class="telemetry-node__label">Height Index</div>
                                </div>
                                <div class="telemetry-node">
                                    <div class="telemetry-node__value">94%</div>
                                    <div class="telemetry-node__label">Workout Consistency</div>
                                </div>
                                <div class="telemetry-node">
                                    <div class="telemetry-node__value">3.2L</div>
                                    <div class="telemetry-node__label">Hydration Index</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Membership Details Card -->
                    <div class="col-xl-6 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <h2 class="h3 mb-4">Membership Privileges</h2>
                            <div class="row g-4 small">
                                <div class="col-sm-6">
                                    <div class="form-label">Member Code</div>
                                    <div class="fw-semibold text-white" style="letter-spacing: 0.05em;"><?= e($member['member_code']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-label">Account Status</div>
                                    <div class="fw-semibold text-white">
                                        <span class="status-pill status-pill--active"><?= e(ucfirst((string) $member['status'])) ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-label">Join Date</div>
                                    <div class="fw-semibold text-white"><?= e(format_date($member['join_date'])) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-label">Expiration Date</div>
                                    <div class="fw-semibold text-white"><?= e(format_date($member['expiration_date'])) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-label">Mobile Phone</div>
                                    <div class="fw-semibold text-white"><?= e($member['phone'] ?: '—') ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-label">Email Address</div>
                                    <div class="fw-semibold text-white"><?= e($member['email']) ?></div>
                                </div>
                                <div class="col-12">
                                    <div class="form-label">Emergency Contact</div>
                                    <div class="fw-semibold text-white"><?= e(($member['emergency_contact_name'] ?? '—') . ' · ' . ($member['emergency_contact_phone'] ?? '—')) ?></div>
                                </div>
                                <div class="col-12">
                                    <div class="form-label">Medical Conditions</div>
                                    <div class="fw-semibold text-white"><?= e($member['medical_conditions'] ?: 'Declares no active medical concerns.') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Member Profile Details Card -->
                    <div class="col-xl-6 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <h2 class="h3 mb-4">Member Identity</h2>
                            <div class="d-flex flex-column flex-sm-row gap-4 align-items-sm-start">
                                <div class="avatar-frame" style="width: 120px; height: 120px; flex: 0 0 120px;">
                                    <img src="<?= e($member['profile_photo'] ? base_url($member['profile_photo']) : asset_url('images/placeholder-avatar.jpg')) ?>" alt="Profile avatar">
                                </div>
                                <div>
                                    <div class="form-label">Residence Address</div>
                                    <div class="fw-semibold text-white mb-4"><?= e($member['address'] ?: '—') ?></div>
                                    
                                    <div class="form-label">Medical & Physical Declaration</div>
                                    <div class="fw-semibold text-white">
                                        <?= e($member['medical_declaration'] ?: 'Member declares that they are fit for high performance physical training.') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Attendance Table -->
                    <div class="col-xl-6 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <h2 class="h3 mb-4">Workout Log</h2>
                            <div class="table-responsive">
                                <table class="table dashboard-table align-middle mb-0">
                                    <thead><tr><th>Check-in Time</th><th>Check-out Time</th><th>Access Mode</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($recentAttendance as $entry) : ?>
                                            <tr>
                                                <td data-label="Check-in Time"><?= e(date('d M Y · H:i', strtotime((string) $entry['check_in_at']))) ?></td>
                                                <td data-label="Check-out Time"><?= e($entry['check_out_at'] ? date('d M Y · H:i', strtotime((string) $entry['check_out_at'])) : 'Open session') ?></td>
                                                <td data-label="Access Mode"><?= e(strtoupper((string) $entry['method'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (!$recentAttendance) : ?>
                                            <tr><td colspan="3" class="text-center py-4">No active check-in logs registered.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payments Table -->
                    <div class="col-xl-6 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <h2 class="h3 mb-4">Financial Invoices</h2>
                            <div class="table-responsive">
                                <table class="table dashboard-table align-middle mb-0">
                                    <thead><tr><th>Invoice Number</th><th>Amount Paid</th><th>Status</th><th>Billing Date</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($recentPayments as $payment) : ?>
                                            <tr>
                                                <td data-label="Invoice Number"><?= e($payment['invoice_number']) ?></td>
                                                <td data-label="Amount Paid"><?= e(money((float) $payment['amount'])) ?></td>
                                                <td data-label="Status">
                                                    <span class="badge <?= e(status_badge_class((string) $payment['status'])) ?>">
                                                        <?= e(ucfirst((string) $payment['status'])) ?>
                                                    </span>
                                                </td>
                                                <td data-label="Billing Date"><?= e(format_date($payment['paid_at'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (!$recentPayments) : ?>
                                            <tr><td colspan="4" class="text-center py-4">No billing records found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="content-panel animate-in" data-animate="up">
                    <p class="mb-0 text-white">No primary member profile is currently linked to this user credentials.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
