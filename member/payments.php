<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['member', 'admin']);
$pageTitle = 'My Payments';
$payments = auth_id() ? db_all('SELECT invoice_number, amount, currency, payment_method, status, paid_at, due_date FROM payments WHERE member_id = :member_id ORDER BY created_at DESC LIMIT 20', ['member_id' => auth_id()]) : [];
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
                    <div class="eyebrow mb-2">Payments</div>
                    <h1 class="section-title mb-3">Billing history.</h1>
                    <div class="table-responsive">
                        <table class="table dashboard-table align-middle mb-0">
                            <thead><tr><th>Invoice</th><th>Amount</th><th>Method</th><th>Status</th><th>Paid At</th></tr></thead>
                            <tbody>
                                <?php foreach ($payments as $payment) : ?>
                                    <tr>
                                        <td data-label="Invoice"><?= e($payment['invoice_number']) ?></td>
                                        <td data-label="Amount"><?= e($payment['currency']) ?> <?= e(number_format((float) $payment['amount'], 2, ',', '.')) ?></td>
                                        <td data-label="Method"><?= e(ucfirst((string) $payment['payment_method'])) ?></td>
                                        <td data-label="Status"><span class="badge <?= e(status_badge_class((string) $payment['status'])) ?>"><?= e(ucfirst((string) $payment['status'])) ?></span></td>
                                        <td data-label="Paid At"><?= e(format_date($payment['paid_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$payments) : ?><tr><td colspan="5" class="text-center text-white-50 py-4">No payment records yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
