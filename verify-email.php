<?php

require_once __DIR__ . '/includes/bootstrap.php';

$email = trim((string) input('email', ''));
$token = trim((string) input('token', ''));
$member = null;

if ($email !== '' && $token !== '') {
    $member = db_one('SELECT id, full_name, email, status, verification_token_hash, verification_token_expires_at FROM members WHERE email = :email AND deleted_at IS NULL LIMIT 1', [
        'email' => $email,
    ]);
}

$tokenIsValid = $member
    && !empty($member['verification_token_hash'])
    && hash_equals((string) $member['verification_token_hash'], hash_token($token))
    && !empty($member['verification_token_expires_at'])
    && strtotime((string) $member['verification_token_expires_at']) >= time();

if ($tokenIsValid) {
    db_run('UPDATE members SET status = :status, account_verified_at = NOW(), verification_token_hash = NULL, verification_token_expires_at = NULL, updated_at = NOW() WHERE id = :id', [
        'status' => 'active',
        'id' => (int) $member['id'],
    ]);

    if (is_logged_in() && auth_role() === 'member' && auth_id() === (int) $member['id']) {
        unset($_SESSION['_pending_verification']);
        flash('success', 'Your email has been confirmed. Welcome back.');
        redirect('member/index.php');
    }

    flash('success', 'Your email has been confirmed. You can now sign in.');
    redirect('login.php');
}

$pageTitle = 'Email Verification';
$bodyClass = 'page-shell login-page';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="panel-card animate-in">
                    <div class="eyebrow mb-2">Email Confirmation</div>
                    <h1 class="section-title mb-3">Confirm your account.</h1>
                    <?php if ($tokenIsValid): ?>
                        <div class="alert alert-success">Your account has been verified.</div>
                    <?php else: ?>
                        <div class="alert alert-danger">This verification link is invalid or has expired.</div>
                        <p class="section-copy">If you already registered, open your dashboard or contact support to send a new confirmation link.</p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-gold" href="<?= e(base_url('login.php')) ?>" data-transition-link>Sign In</a>
                        <a class="btn btn-outline-light" href="<?= e(base_url('index.php')) ?>" data-transition-link>Back Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>