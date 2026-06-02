<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    $role = auth_role() ?? 'member';
    redirect($role === 'admin' ? 'admin/index.php' : ($role === 'trainer' ? 'trainer/index.php' : 'member/index.php'));
}

$pageTitle = 'Sign In';
$bodyClass = 'page-shell login-page';

if (is_post()) {
    verify_csrf_token();

    $_SESSION['_old'] = $_POST;

    $role = (string) input('role', 'member');
    $email = trim((string) input('email', ''));
    $password = (string) input('password', '');

    if ($email === '' || $password === '') {
        flash('error', 'Email and password are required.');
    } else {
        $user = authenticate_account($role, $email, $password);
        $loginCompleted = false;

        if ($user) {
            if ($role === 'member' && (($user['status'] ?? '') !== 'active' || empty($user['verified']))) {
                flash('error', 'Your account is waiting for email verification. Check your inbox or dashboard confirmation link first.');
            } else {
                if ($role === 'member') {
                    db_run('UPDATE members SET last_login_at = NOW() WHERE id = :id', ['id' => (int) $user['id']]);
                } elseif ($role === 'admin') {
                    db_run('UPDATE admins SET last_login_at = NOW() WHERE id = :id', ['id' => (int) $user['id']]);
                }

                login_user($user);
                unset($_SESSION['_old']);
                flash('success', 'Welcome back to Your Second Home.');

                redirect($role === 'admin' ? 'admin/index.php' : ($role === 'trainer' ? 'trainer/index.php' : 'member/index.php'));
                $loginCompleted = true;
            }
        }

        if (!$loginCompleted && !$user) {
            flash('error', 'Invalid credentials or inactive account.');
        }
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
                    <div class="eyebrow mb-2">Member Access</div>
                    <h1 class="section-title mb-3">Sign in with precision.</h1>
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                    <form method="post" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Access Level</label>
                            <select name="role" class="form-select" required>
                                <option value="member" <?= old('role', 'member') === 'member' ? 'selected' : '' ?>>Member</option>
                                <option value="trainer" <?= old('role') === 'trainer' ? 'selected' : '' ?>>Trainer</option>
                                <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= e(old('email')) ?>" class="form-control form-control-lg" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button class="btn btn-gold btn-lg w-100">Enter The Club</button>
                    </form>
                    <div class="d-flex flex-wrap justify-content-between gap-3 mt-4 small">
                        <a href="<?= e(base_url('register.php')) ?>" data-transition-link>Join now</a>
                        <a href="<?= e(base_url('forgot-password.php')) ?>" data-transition-link>Forgot password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
