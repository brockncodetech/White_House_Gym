<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['member', 'admin']);
$pageTitle = 'My Plan';

$member = auth_id() ? db_one('SELECT m.*, p.name AS plan_name, p.description AS plan_description, p.price, p.duration_months FROM members m LEFT JOIN membership_plans p ON p.id = m.membership_plan_id WHERE m.id = :id AND m.deleted_at IS NULL LIMIT 1', ['id' => auth_id()]) : null;

$activePlans = active_membership_plans();

if (is_post() && $member) {
    verify_csrf_token();

    $newPlanId = (int) input('membership_plan_id', 0);
    $selectedPlan = db_one('SELECT * FROM membership_plans WHERE id = :id AND status = :status LIMIT 1', [
        'id' => $newPlanId,
        'status' => 'active',
    ]);

    if (!$selectedPlan) {
        flash('error', 'Selected membership plan is invalid or unavailable.');
        redirect('member/plan.php');
    }

    if ((int) $member['membership_plan_id'] === $newPlanId) {
        flash('error', 'You are already subscribed to this membership plan.');
        redirect('member/plan.php');
    }

    // Process plan change
    $joinDate = new DateTimeImmutable('today');
    $expirationDate = $joinDate->modify('+' . (int) $selectedPlan['duration_months'] . ' months')->format('Y-m-d');
    $invoiceNum = generate_invoice_number();
    $amount = (float) $selectedPlan['price'];

    // 1. Create automatic payment invoice
    db_run(
        'INSERT INTO payments (
            member_id, membership_plan_id, invoice_number, amount, currency, 
            payment_method, status, due_date, notes, created_at, updated_at
        ) VALUES (
            :member_id, :membership_plan_id, :invoice_number, :amount, :currency,
            :payment_method, :status, :due_date, :notes, NOW(), NOW()
        )',
        [
            'member_id' => (int) $member['id'],
            'membership_plan_id' => $newPlanId,
            'invoice_number' => $invoiceNum,
            'amount' => $amount,
            'currency' => 'EUR',
            'payment_method' => 'online',
            'status' => 'pending',
            'due_date' => $joinDate->format('Y-m-d'),
            'notes' => 'Invoice automatically generated for membership change to: ' . $selectedPlan['name'],
        ]
    );

    // 2. Update member details
    $newStatus = ($member['status'] === 'expired') ? 'active' : $member['status'];
    db_run(
        'UPDATE members SET 
            membership_plan_id = :membership_plan_id, 
            expiration_date = :expiration_date,
            status = :status,
            updated_at = NOW() 
        WHERE id = :id',
        [
            'membership_plan_id' => $newPlanId,
            'expiration_date' => $expirationDate,
            'status' => $newStatus,
            'id' => (int) $member['id'],
        ]
    );

    flash('success', "Plan successfully updated to {$selectedPlan['name']}. Invoice #{$invoiceNum} has been generated. Please pay online to activate full privileges.");
    redirect('member/plan.php');
}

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
                    <div class="eyebrow mb-2">My Plan</div>
                    <h1 class="section-title mb-3">Membership Overview.</h1>
                    <p class="section-copy">Review details of your current gym access or upgrade your membership instantly to unlock premium club benefits.</p>
                </div>

                <?php if ($error = flash('error')): ?><div class="alert alert-danger mb-4"><?= e($error) ?></div><?php endif; ?>
                <?php if ($success = flash('success')): ?><div class="alert alert-success mb-4"><?= e($success) ?></div><?php endif; ?>

                <div class="row g-4">
                    <!-- Left Side: Current Plan Panel -->
                    <div class="col-xl-4">
                        <div class="content-panel animate-in h-100">
                            <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Active Subscription</h2>
                            <?php if ($member && $member['plan_name']) : ?>
                                <div class="dashboard-metric mb-3">
                                    <div class="dashboard-metric__label">Current Plan</div>
                                    <div class="dashboard-metric__value" style="font-size: 1.5rem;"><?= e($member['plan_name']) ?></div>
                                </div>
                                <div class="small text-white-50 space-y-2">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Cost:</span>
                                        <span class="fw-semibold text-white"><?= e(money((float) $member['price'])) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Duration:</span>
                                        <span class="fw-semibold text-white"><?= e((string) $member['duration_months']) ?> months</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Join Date:</span>
                                        <span class="fw-semibold text-white"><?= e(format_date($member['join_date'])) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>Expiration Date:</span>
                                        <span class="fw-semibold text-white"><?= e(format_date($member['expiration_date'])) ?></span>
                                    </div>
                                    <div class="border-top border-secondary pt-3 mt-3">
                                        <p class="mb-0 text-white-50 italic"><?= e($member['plan_description'] ?: 'No plan description available.') ?></p>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="alert alert-warning">No active membership plan is assigned to your account yet. Choose a plan from the list below to get started!</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Side: Change/Upgrade Plan -->
                    <div class="col-xl-8">
                        <div class="content-panel animate-in">
                            <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Upgrade or Switch Plans</h2>
                            <p class="text-white-50 small mb-4">Switching plans automatically generates a pending payment invoice for the new plan and extends your expiration date based on the plan duration.</p>
                            
                            <form method="post">
                                <?= csrf_field() ?>
                                <div class="row g-3">
                                    <?php foreach ($activePlans as $plan) : ?>
                                        <?php 
                                            $isCurrent = $member && (int) $member['membership_plan_id'] === (int) $plan['id']; 
                                        ?>
                                        <div class="col-md-6">
                                            <div class="membership-card <?= $plan['is_featured'] ? 'membership-card--featured' : '' ?> p-4 h-100 d-flex flex-column justify-content-between border border-secondary rounded position-relative" style="background: rgba(255,255,255,0.03);">
                                                <div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <div class="membership-card__meta fw-bold text-uppercase"><?= e($plan['name']) ?></div>
                                                        <?php if ($plan['is_featured']) : ?>
                                                            <span class="badge bg-warning text-dark text-uppercase font-size-xs px-2 py-1">Popular</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="membership-card__price mb-3" style="font-size: 1.75rem; font-family: 'Playfair Display', serif;"><?= e(money((float) $plan['price'])) ?></div>
                                                    <p class="text-white-50 small mb-4"><?= e($plan['description'] ?: 'Get complete access to gym facilities.') ?></p>
                                                </div>
                                                
                                                <div class="mt-auto border-top border-secondary pt-3 d-flex justify-content-between align-items-center">
                                                    <span class="text-white-50 small"><?= e((string) $plan['duration_months']) ?> month duration</span>
                                                    <?php if ($isCurrent) : ?>
                                                        <button type="button" class="btn btn-outline-light btn-sm disabled" disabled>Your Current Plan</button>
                                                    <?php else : ?>
                                                        <button type="submit" name="membership_plan_id" value="<?= e((string) $plan['id']) ?>" class="btn btn-gold btn-sm">Select Plan</button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
