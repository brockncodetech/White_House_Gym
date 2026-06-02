<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in() && auth_role() === 'member') {
    redirect('member/index.php');
}

$pageTitle = 'Reset Password';
$bodyClass = 'page-shell login-page';
$email = trim((string) input('email', ''));
$token = trim((string) input('token', ''));
$member = null;

if ($email !== '' && $token !== '') {
    $member = db_one('SELECT id, full_name, email, password_reset_token_hash, password_reset_token_expires_at FROM members WHERE email = :email AND deleted_at IS NULL LIMIT 1', [
        'email' => $email,
    ]);
}

$tokenIsValid = $member
    && !empty($member['password_reset_token_hash'])
    && hash_equals((string) $member['password_reset_token_hash'], hash_token($token))
    && !empty($member['password_reset_token_expires_at'])
    && strtotime((string) $member['password_reset_token_expires_at']) >= time();

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $password = (string) input('password', '');
    $passwordConfirmation = (string) input('password_confirmation', '');

    if (!$tokenIsValid) {
        flash('error', 'This reset link is invalid or has expired.');
    } elseif ($password === '' || strlen($password) < 8) {
        flash('error', 'Password must be at least 8 characters long.');
    } elseif ($password !== $passwordConfirmation) {
        flash('error', 'Passwords do not match.');
    } else {
        db_run('UPDATE members SET password_hash = :password_hash, password_reset_token_hash = NULL, password_reset_token_expires_at = NULL, updated_at = NOW() WHERE id = :id', [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'id' => (int) $member['id'],
        ]);

        unset($_SESSION['_old']);
        flash('success', 'Your password has been reset successfully. You can sign in now.');
        redirect('login.php');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="panel-card animate-in">
                    <div class="eyebrow mb-2">Reset Password</div>
                    <h1 class="section-title mb-3">Choose a new password.</h1>
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if (!$tokenIsValid): ?>
                        <div class="alert alert-warning">This link cannot be used. Request a new reset link from the recovery page.</div>
                        <a class="btn btn-gold" href="<?= e(base_url('forgot-password.php')) ?>" data-transition-link>Request another link</a>
                    <?php else: ?>
                        <form method="post" data-validate="true" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="email" value="<?= e($email) ?>">
                            <input type="hidden" name="token" value="<?= e($token) ?>">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control form-control-lg glass-input" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-lg glass-input" required>
                            </div>
                            <button class="btn btn-gold btn-lg w-100">Update Password</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>