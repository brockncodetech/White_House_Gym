<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

$memberId = (int) input('id', 0);
$member = db_one('SELECT * FROM members WHERE id = :id AND deleted_at IS NULL LIMIT 1', ['id' => $memberId]);

if (!$member) {
    http_response_code(404);
    exit('Member not found.');
}

$pageTitle = 'Edit Member';
$isEdit = true;
$plans = active_membership_plans();

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    if (input('archive') === '1') {
        db_run('UPDATE members SET status = :status, deleted_at = NOW(), updated_at = NOW() WHERE id = :id', [
            'status' => 'inactive',
            'id' => $memberId,
        ]);

        unset($_SESSION['_old']);
        flash('success', 'Member archived successfully.');
        redirect('admin/members/index.php');
    }

    $fullName = trim((string) input('full_name', ''));
    $email = trim((string) input('email', ''));
    $password = (string) input('password', '');
    $joinDate = trim((string) input('join_date', $member['join_date']));
    $status = trim((string) input('status', $member['status']));
    $membershipPlanId = input('membership_plan_id', '');
    $expirationDate = trim((string) input('expiration_date', ''));
    $errors = [];

    if ($fullName === '') { $errors[] = 'Full name is required.'; }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }

    if (db_one('SELECT id FROM members WHERE email = :email AND id <> :id AND deleted_at IS NULL LIMIT 1', [
        'email' => $email,
        'id' => $memberId,
    ])) {
        $errors[] = 'Another member already uses this email.';
    }

    if ($errors === []) {
        $plan = $membershipPlanId !== '' ? db_one('SELECT id, duration_months FROM membership_plans WHERE id = :id LIMIT 1', ['id' => (int) $membershipPlanId]) : null;
        if ($expirationDate === '' && $plan) {
            $date = new DateTime($joinDate);
            $date->modify('+' . (int) $plan['duration_months'] . ' months');
            $expirationDate = $date->format('Y-m-d');
        }

        $photoPath = $member['profile_photo'];
        if (!empty($_FILES['profile_photo']['name'])) {
            $upload = handle_upload($_FILES['profile_photo'], __DIR__ . '/../../uploads/members', ['jpg', 'jpeg', 'png', 'webp'], app_config()['upload_max_bytes']);
            if (!$upload['ok']) {
                $errors[] = $upload['message'];
            } else {
                $photoPath = 'uploads/members/' . $upload['filename'];
            }
        }

        if ($errors === []) {
            $sql = 'UPDATE members SET membership_plan_id = :membership_plan_id, full_name = :full_name, email = :email, phone = :phone, date_of_birth = :date_of_birth, gender = :gender, address = :address, emergency_contact_name = :emergency_contact_name, emergency_contact_phone = :emergency_contact_phone, join_date = :join_date, expiration_date = :expiration_date, status = :status, profile_photo = :profile_photo, notes = :notes, updated_at = NOW()';
            $params = [
                'membership_plan_id' => $membershipPlanId !== '' ? (int) $membershipPlanId : null,
                'full_name' => $fullName,
                'email' => $email,
                'phone' => trim((string) input('phone', '')) ?: null,
                'date_of_birth' => trim((string) input('date_of_birth', '')) ?: null,
                'gender' => trim((string) input('gender', '')) ?: null,
                'address' => trim((string) input('address', '')) ?: null,
                'emergency_contact_name' => trim((string) input('emergency_contact_name', '')) ?: null,
                'emergency_contact_phone' => trim((string) input('emergency_contact_phone', '')) ?: null,
                'join_date' => $joinDate,
                'expiration_date' => $expirationDate !== '' ? $expirationDate : null,
                'status' => in_array($status, ['pending', 'active', 'suspended', 'expired'], true) ? $status : 'pending',
                'profile_photo' => $photoPath,
                'notes' => trim((string) input('notes', '')) ?: null,
                'id' => $memberId,
            ];

            if ($password !== '') {
                $sql .= ', password_hash = :password_hash';
                $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $sql .= ' WHERE id = :id';
            db_run($sql, $params);

            unset($_SESSION['_old']);
            flash('success', 'Member updated successfully.');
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
                    <h1 class="section-title mb-0">Edit member.</h1>
                </div>

                <div class="panel-card animate-in">
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post" enctype="multipart/form-data" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <?php require __DIR__ . '/form.php'; ?>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-gold btn-lg">Update Member</button>
                            <a class="btn btn-outline-light btn-lg" href="<?= e(base_url('admin/members/index.php')) ?>">Back</a>
                        </div>
                    </form>
                    <form method="post" class="mt-3" onsubmit="return confirm('Archive this member?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="archive" value="1">
                        <button class="btn btn-outline-danger">Archive Member</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
