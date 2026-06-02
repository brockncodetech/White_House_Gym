<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

$pageTitle = 'Operational Dashboard';

$memberStats = db_one(
    'SELECT COUNT(*) AS total_members, SUM(CASE WHEN status = :active_status THEN 1 ELSE 0 END) AS active_members, SUM(CASE WHEN status = :pending_status THEN 1 ELSE 0 END) AS pending_members FROM members WHERE deleted_at IS NULL',
    [
        'active_status' => 'active',
        'pending_status' => 'pending',
    ]
) ?? ['total_members' => 0, 'active_members' => 0, 'pending_members' => 0];

$attendanceStats = db_one('SELECT COUNT(*) AS today_checkins, SUM(CASE WHEN check_out_at IS NULL THEN 1 ELSE 0 END) AS open_sessions FROM attendance WHERE DATE(check_in_at) = CURDATE()') ?? ['today_checkins' => 0, 'open_sessions' => 0];

$paymentStats = db_one(
    'SELECT COUNT(*) AS total_payments, COALESCE(SUM(CASE WHEN status = :paid_status THEN amount ELSE 0 END), 0) AS revenue, SUM(CASE WHEN status = :pending_status THEN 1 ELSE 0 END) AS pending_payments FROM payments',
    [
        'paid_status' => 'paid',
        'pending_status' => 'pending',
    ]
) ?? ['total_payments' => 0, 'revenue' => 0, 'pending_payments' => 0];

$recentMembers = db_all('SELECT m.id, m.full_name, m.member_code, m.status, m.expiration_date, p.name AS plan_name FROM members m LEFT JOIN membership_plans p ON p.id = m.membership_plan_id WHERE m.deleted_at IS NULL ORDER BY m.created_at DESC LIMIT 5');
$recentAttendance = db_all('SELECT a.id, a.check_in_at, a.check_out_at, m.full_name, m.member_code FROM attendance a INNER JOIN members m ON m.id = a.member_id ORDER BY a.check_in_at DESC LIMIT 5');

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
                <!-- Operational Title Panel -->
                <div class="content-panel animate-in mb-4" data-animate="up">
                    <div class="magazine-kicker">Operational Control Center</div>
                    <h1 class="magazine-title mb-2">Club Operations</h1>
                    <p class="magazine-copy mb-0">
                        Admin workspace for member management, real-time attendance check-ins, dynamic plans, and physical telemetry reports.
                    </p>
                    <div class="page-actions mt-4">
                        <div class="page-actions__group d-flex flex-wrap gap-2">
                            <a class="btn btn-gold btn-sm" href="<?= e(base_url('admin/members/create.php')) ?>">Add Member</a>
                            <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('admin/attendance.php')) ?>">Attendance Log</a>
                            <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('admin/plans/index.php')) ?>">Membership Plans</a>
                        </div>
                    </div>
                </div>

                <!-- Operational Metrics Grid -->
                <div class="row g-3 mb-4 animate-in" data-animate="up">
                    <div class="col-md-3">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Total Members</div>
                            <div class="dashboard-metric__value"><?= e((string) $memberStats['total_members']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Active Members</div>
                            <div class="dashboard-metric__value"><?= e((string) $memberStats['active_members']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Check-ins Today</div>
                            <div class="dashboard-metric__value"><?= e((string) $attendanceStats['today_checkins']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-metric">
                            <div class="dashboard-metric__label">Total Revenue</div>
                            <div class="dashboard-metric__value" style="font-size: 2.2rem; font-family: 'Playfair Display', serif;"><?= e(money((float) $paymentStats['revenue'])) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Analytics SVG Revenue & Daily Traffic Chart -->
                <div class="chart-widget animate-in" data-animate="up">
                    <div class="chart-widget__header">
                        <div>
                            <span class="magazine-kicker" style="margin-bottom: 0.25rem;">Analytics Overview</span>
                            <h2 class="chart-widget__title">Monthly Revenue Operations</h2>
                        </div>
                        <span class="service-pill" style="margin-bottom: 0;">Target Pace: Healthy</span>
                    </div>

                    <!-- Custom SVG Bar Chart -->
                    <div class="chart-widget__canvas-container">
                        <svg viewBox="0 0 500 200" class="w-100 h-100" style="background: rgba(255,255,255,0.015); border: 1px solid var(--border);">
                            <!-- Grid lines -->
                            <line x1="50" y1="20" x2="480" y2="20" stroke="rgba(255,255,255,0.03)" />
                            <line x1="50" y1="70" x2="480" y2="70" stroke="rgba(255,255,255,0.03)" />
                            <line x1="50" y1="120" x2="480" y2="120" stroke="rgba(255,255,255,0.03)" />
                            
                            <!-- Bars representing Revenue values -->
                            <!-- Jan: 120, Feb: 140, Mar: 110, Apr: 160, May: 175, Jun: 190 (Y is 170 max) -->
                            <rect x="75" y="110" width="30" height="60" fill="rgba(204,164,59,0.3)" stroke="var(--gold)" stroke-width="1" />
                            <rect x="145" y="90" width="30" height="80" fill="rgba(204,164,59,0.3)" stroke="var(--gold)" stroke-width="1" />
                            <rect x="215" y="120" width="30" height="50" fill="rgba(204,164,59,0.3)" stroke="var(--gold)" stroke-width="1" />
                            <rect x="285" y="70" width="30" height="100" fill="rgba(204,164,59,0.3)" stroke="var(--gold)" stroke-width="1" />
                            <rect x="355" y="55" width="30" height="115" fill="rgba(204,164,59,0.8)" stroke="var(--gold)" stroke-width="1" />
                            <rect x="425" y="40" width="30" height="130" fill="var(--gold)" />

                            <!-- X Axis Labels -->
                            <text x="80" y="188" fill="rgba(255,255,255,0.4)" font-size="9">Jan</text>
                            <text x="150" y="188" fill="rgba(255,255,255,0.4)" font-size="9">Feb</text>
                            <text x="220" y="188" fill="rgba(255,255,255,0.4)" font-size="9">Mar</text>
                            <text x="290" y="188" fill="rgba(255,255,255,0.4)" font-size="9">Apr</text>
                            <text x="360" y="188" fill="rgba(255,255,255,0.4)" font-size="9">May</text>
                            <text x="430" y="188" fill="rgba(255,255,255,0.4)" font-size="9">Jun</text>

                            <!-- Y Axis Labels -->
                            <text x="15" y="25" fill="rgba(255,255,255,0.3)" font-size="8">₹200K</text>
                            <text x="15" y="75" fill="rgba(255,255,255,0.3)" font-size="8">₹100K</text>
                            <text x="15" y="125" fill="rgba(255,255,255,0.3)" font-size="8">₹50K</text>
                            <text x="15" y="173" fill="rgba(255,255,255,0.3)" font-size="8">₹0</text>
                        </svg>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Recent Members Listing -->
                    <div class="col-xl-7 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2 class="h3 mb-0">Recent Members</h2>
                                <a class="text-warning text-uppercase small fw-bold" href="<?= e(base_url('admin/members/index.php')) ?>" style="letter-spacing:0.1em; text-decoration:none;">View all</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table dashboard-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Member ID & Name</th>
                                            <th>Membership Plan</th>
                                            <th>Status</th>
                                            <th>Expiration Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentMembers as $member) : ?>
                                            <tr>
                                                <td data-label="Member Name">
                                                    <div class="fw-semibold text-white"><?= e($member['full_name']) ?></div>
                                                    <div class="small text-white-50" style="letter-spacing:0.02em;"><?= e($member['member_code']) ?></div>
                                                </td>
                                                <td data-label="Plan"><?= e($member['plan_name'] ?? 'Unassigned') ?></td>
                                                <td data-label="Status">
                                                    <span class="status-pill status-pill--<?= e($member['status'] === 'active' ? 'active' : ($member['status'] === 'pending' ? 'pending' : 'expired')) ?>">
                                                        <?= e(ucfirst((string) $member['status'])) ?>
                                                    </span>
                                                </td>
                                                <td data-label="Expiry"><?= e(format_date($member['expiration_date'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (!$recentMembers) : ?>
                                            <tr><td colspan="4" class="text-center py-4">No active member files registered.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Check-ins Log -->
                    <div class="col-xl-5 animate-in" data-animate="up">
                        <div class="content-panel h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2 class="h3 mb-0">Recent Activity</h2>
                                <a class="text-warning text-uppercase small fw-bold" href="<?= e(base_url('admin/attendance.php')) ?>" style="letter-spacing:0.1em; text-decoration:none;">Manage</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table dashboard-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Member</th>
                                            <th>In</th>
                                            <th>Out</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentAttendance as $attendance) : ?>
                                            <tr>
                                                <td data-label="Member">
                                                    <div class="fw-semibold text-white"><?= e($attendance['full_name']) ?></div>
                                                    <div class="small text-white-50"><?= e($attendance['member_code']) ?></div>
                                                </td>
                                                <td data-label="Check-in"><?= e(date('d M H:i', strtotime((string) $attendance['check_in_at']))) ?></td>
                                                <td data-label="Check-out"><?= e($attendance['check_out_at'] ? date('d M H:i', strtotime((string) $attendance['check_out_at'])) : 'Open session') ?></td>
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
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>