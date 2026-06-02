<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Add Member';
$isEdit = false;
$member = [];
$plans = active_membership_plans();

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $fullName = trim((string) input('full_name', ''));
    $email = trim((string) input('email', ''));
    $password = (string) input('password', '');
    $joinDate = trim((string) input('join_date', date('Y-m-d')));
    $status = trim((string) input('status', 'pending'));
    $membershipPlanId = input('membership_plan_id', '');
    $expirationDate = trim((string) input('expiration_date', ''));

    $errors = [];
    if ($fullName === '') { $errors[] = 'Full name is required.'; }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }
    if ($password === '') { $errors[] = 'Password is required.'; }

    if (db_one('SELECT id FROM members WHERE email = :email AND deleted_at IS NULL LIMIT 1', ['email' => $email])) {
        $errors[] = 'A member with this email already exists.';
    }

    if ($errors === []) {
        $plan = $membershipPlanId !== '' ? db_one('SELECT id, duration_months FROM membership_plans WHERE id = :id LIMIT 1', ['id' => (int) $membershipPlanId]) : null;
        if ($expirationDate === '' && $plan) {
            $date = new DateTime($joinDate);
            $date->modify('+' . (int) $plan['duration_months'] . ' months');
            $expirationDate = $date->format('Y-m-d');
        }

        $photoPath = null;
        if (!empty($_FILES['profile_photo']['name'])) {
            $upload = handle_upload($_FILES['profile_photo'], __DIR__ . '/../../uploads/members', ['jpg', 'jpeg', 'png', 'webp'], app_config()['upload_max_bytes']);
            if (!$upload['ok']) {
                $errors[] = $upload['message'];
            } else {
                $photoPath = 'uploads/members/' . $upload['filename'];
            }
        }

        if ($errors === []) {
            db_run(
                'INSERT INTO members (membership_plan_id, full_name, email, phone, date_of_birth, gender, address, emergency_contact_name, emergency_contact_phone, password_hash, member_code, join_date, expiration_date, status, profile_photo, notes, created_at, updated_at)
                 VALUES (:membership_plan_id, :full_name, :email, :phone, :date_of_birth, :gender, :address, :emergency_contact_name, :emergency_contact_phone, :password_hash, :member_code, :join_date, :expiration_date, :status, :profile_photo, :notes, NOW(), NOW())',
                [
                    'membership_plan_id' => $membershipPlanId !== '' ? (int) $membershipPlanId : null,
                    'full_name' => $fullName,
                    'email' => $email,
                    'phone' => trim((string) input('phone', '')) ?: null,
                    'date_of_birth' => trim((string) input('date_of_birth', '')) ?: null,
                    'gender' => trim((string) input('gender', '')) ?: null,
                    'address' => trim((string) input('address', '')) ?: null,
                    'emergency_contact_name' => trim((string) input('emergency_contact_name', '')) ?: null,
                    'emergency_contact_phone' => trim((string) input('emergency_contact_phone', '')) ?: null,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'member_code' => generate_member_code(),
                    'join_date' => $joinDate,
                    'expiration_date' => $expirationDate !== '' ? $expirationDate : null,
                    'status' => in_array($status, ['pending', 'active', 'suspended', 'expired'], true) ? $status : 'pending',
                    'profile_photo' => $photoPath,
                    'notes' => trim((string) input('notes', '')) ?: null,
                ]
            );

            unset($_SESSION['_old']);
            flash('success', 'Member created successfully.');
            redirect('admin/members/index.php');
        }
    }

    foreach ($errors as $error) {
        flash('error', $error);
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../../includes/sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="panel-card animate-in mb-4">
                    <div class="eyebrow mb-2">Members</div>
                    <h1 class="section-title mb-0">Add new member.</h1>
                </div>

                <div class="panel-card animate-in">
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post" enctype="multipart/form-data" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <?php require __DIR__ . '/form.php'; ?>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-gold btn-lg">Save Member</button>
                            <a class="btn btn-outline-light btn-lg" href="<?= e(base_url('admin/members/index.php')) ?>">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
