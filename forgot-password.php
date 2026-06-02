<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in() && auth_role() === 'member') {
    redirect('member/index.php');
}

$pageTitle = 'Forgot Password';
$bodyClass = 'page-shell login-page';
$resetLink = null;
$message = null;

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $email = trim((string) input('email', ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please enter a valid email address.');
    } else {
        $member = db_one('SELECT id, full_name, email, status, account_verified_at FROM members WHERE email = :email AND deleted_at IS NULL LIMIT 1', [
            'email' => $email,
        ]);

        if ($member && ($member['status'] === 'active' || !empty($member['account_verified_at']))) {
            $token = random_token(24);
            $resetLink = member_password_reset_url($email, $token);
            db_run('UPDATE members SET password_reset_token_hash = :token_hash, password_reset_token_expires_at = :expires_at, updated_at = NOW() WHERE id = :id', [
                'token_hash' => hash_token($token),
                'expires_at' => (new DateTimeImmutable('+60 minutes'))->format('Y-m-d H:i:s'),
                'id' => (int) $member['id'],
            ]);

            send_app_email(
                $email,
                'Reset your White House The Gym password',
                "Hello {$member['full_name']},\n\nUse the link below to reset your password:\n{$resetLink}\n\nThis link expires in 60 minutes.\n\nIf you did not request this reset, you can ignore this email."
            );
        }

        $message = 'If an account matches that email, a password reset link has been prepared.';
        unset($_SESSION['_old']);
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
                    <div class="eyebrow mb-2">Password Recovery</div>
                    <h1 class="section-title mb-3">Reset access to your second home.</h1>
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
                    <?php if ($resetLink): ?>
                        <div class="highlight-panel mb-4">
                            <div class="section-kicker mb-2">Local Reset Link</div>
                            <a class="btn btn-gold" href="<?= e($resetLink) ?>" data-transition-link>Open Password Reset</a>
                        </div>
                    <?php endif; ?>
                    <form method="post" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= e(old('email')) ?>" class="form-control form-control-lg glass-input" required>
                        </div>
                        <button class="btn btn-gold btn-lg w-100">Send Reset Link</button>
                    </form>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="<?= e(base_url('login.php')) ?>" data-transition-link>Back to sign in</a>
                        <a href="<?= e(base_url('register.php')) ?>" data-transition-link>Create an account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>