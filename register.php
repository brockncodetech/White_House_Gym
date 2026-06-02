<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    $role = auth_role() ?? 'member';
    redirect($role === 'admin' ? 'admin/index.php' : ($role === 'trainer' ? 'trainer/index.php' : 'member/index.php'));
}

$pageTitle = 'Join The Club';
$bodyClass = 'page-shell login-page';
$plans = active_membership_plans();
$planMap = [];

foreach ($plans as $plan) {
    $planMap[(int) $plan['id']] = $plan;
}

$fitnessGoals = [
    'weight-loss' => 'Weight Loss',
    'muscle-gain' => 'Muscle Gain',
    'strength' => 'Strength',
    'endurance' => 'Endurance',
    'mobility' => 'Mobility',
    'general-fitness' => 'General Fitness',
    'athletic-performance' => 'Athletic Performance',
];

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $fullName = trim((string) input('full_name', ''));
    $email = trim((string) input('email', ''));
    $phone = trim((string) input('phone', ''));
    $gender = trim((string) input('gender', ''));
    $dateOfBirth = trim((string) input('date_of_birth', ''));
    $address = trim((string) input('address', ''));
    $fitnessGoal = trim((string) input('fitness_goal', ''));
    $heightCm = trim((string) input('height_cm', ''));
    $weightKg = trim((string) input('weight_kg', ''));
    $medicalConditions = trim((string) input('medical_conditions', ''));
    $emergencyContactName = trim((string) input('emergency_contact_name', ''));
    $emergencyContactPhone = trim((string) input('emergency_contact_phone', ''));
    $password = (string) input('password', '');
    $passwordConfirmation = (string) input('password_confirmation', '');
    $membershipPlanId = (int) input('membership_plan_id', 0);
    $medicalDeclaration = trim((string) input('medical_declaration', ''));

    $errors = [];

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (db_one('SELECT id FROM members WHERE email = :email AND deleted_at IS NULL LIMIT 1', ['email' => $email])) {
        $errors[] = 'An account with this email already exists.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $errors[] = 'Phone number format is invalid.';
    }

    if (!in_array($gender, ['male', 'female', 'other'], true)) {
        $errors[] = 'Please choose a gender.';
    }

    if ($dateOfBirth === '' || !DateTime::createFromFormat('Y-m-d', $dateOfBirth)) {
        $errors[] = 'Valid date of birth is required.';
    } else {
        $dob = new DateTimeImmutable($dateOfBirth);
        $age = $dob->diff(new DateTimeImmutable('today'))->y;
        if ($age < 13) {
            $errors[] = 'Members must be at least 13 years old.';
        }
    }

    if ($address === '') {
        $errors[] = 'Address is required.';
    }

    if ($fitnessGoal === '' || !array_key_exists($fitnessGoal, $fitnessGoals)) {
        $errors[] = 'Please choose a fitness goal.';
    }

    if ($heightCm === '' || !is_numeric($heightCm) || (float) $heightCm < 100 || (float) $heightCm > 250) {
        $errors[] = 'Height must be between 100 and 250 cm.';
    }

    if ($weightKg === '' || !is_numeric($weightKg) || (float) $weightKg < 20 || (float) $weightKg > 400) {
        $errors[] = 'Weight must be between 20 and 400 kg.';
    }

    if ($emergencyContactName === '') {
        $errors[] = 'Emergency contact name is required.';
    }

    if ($emergencyContactPhone === '') {
        $errors[] = 'Emergency contact phone is required.';
    }

    if ($password === '' || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Passwords do not match.';
    }

    if ($membershipPlanId <= 0 || !isset($planMap[$membershipPlanId])) {
        $errors[] = 'Please select a membership plan.';
    }

    if ($medicalDeclaration === '') {
        $errors[] = 'Please confirm the medical declaration.';
    }

    $photoPath = null;
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload = handle_upload($_FILES['profile_photo'], __DIR__ . '/uploads/members', ['jpg', 'jpeg', 'png', 'webp'], app_config()['upload_max_bytes']);
        if (!$upload['ok']) {
            $errors[] = $upload['message'];
        } else {
            $photoPath = 'uploads/members/' . $upload['filename'];
        }
    }

    if ($errors === []) {
        $plan = db_one('SELECT id, name, duration_months FROM membership_plans WHERE id = :id AND status = :status LIMIT 1', [
            'id' => $membershipPlanId,
            'status' => 'active',
        ]);

        if (!$plan) {
            flash('error', 'Selected membership plan is unavailable.');
            redirect('register.php');
        }

        $joinDate = new DateTimeImmutable('today');
        $expirationDate = $joinDate->modify('+' . (int) $plan['duration_months'] . ' months')->format('Y-m-d');
        $verificationToken = random_token(24);
        $verificationLink = member_verification_url($email, $verificationToken);
        $medicalDeclarationText = 'I confirm that the information provided is accurate and complete, and I understand that White House The Gym may contact my emergency contact if needed.';

        db_run(
            'INSERT INTO members (
                membership_plan_id, full_name, email, phone, date_of_birth, gender, address, emergency_contact_name,
                emergency_contact_phone, password_hash, member_code, join_date, expiration_date, status, profile_photo,
                fitness_goal, height_cm, weight_kg, medical_conditions, medical_declaration, account_verified_at,
                verification_token_hash, verification_token_expires_at, verification_email_sent_at, created_at, updated_at
            ) VALUES (
                :membership_plan_id, :full_name, :email, :phone, :date_of_birth, :gender, :address, :emergency_contact_name,
                :emergency_contact_phone, :password_hash, :member_code, :join_date, :expiration_date, :status, :profile_photo,
                :fitness_goal, :height_cm, :weight_kg, :medical_conditions, :medical_declaration, :account_verified_at,
                :verification_token_hash, :verification_token_expires_at, :verification_email_sent_at, NOW(), NOW()
            )',
            [
                'membership_plan_id' => $membershipPlanId,
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $phone !== '' ? $phone : null,
                'date_of_birth' => $dateOfBirth,
                'gender' => $gender,
                'address' => $address,
                'emergency_contact_name' => $emergencyContactName,
                'emergency_contact_phone' => $emergencyContactPhone,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'member_code' => generate_member_code(),
                'join_date' => $joinDate->format('Y-m-d'),
                'expiration_date' => $expirationDate,
                'status' => 'pending',
                'profile_photo' => $photoPath,
                'fitness_goal' => $fitnessGoals[$fitnessGoal],
                'height_cm' => (float) $heightCm,
                'weight_kg' => (float) $weightKg,
                'medical_conditions' => $medicalConditions !== '' ? $medicalConditions : null,
                'medical_declaration' => $medicalDeclarationText,
                'account_verified_at' => null,
                'verification_token_hash' => hash_token($verificationToken),
                'verification_token_expires_at' => $joinDate->modify('+24 hours')->format('Y-m-d H:i:s'),
                'verification_email_sent_at' => date('Y-m-d H:i:s'),
            ]
        );

        $memberId = (int) db()->lastInsertId();
        $memberRow = db_one('SELECT member_code FROM members WHERE id = :id LIMIT 1', ['id' => $memberId]);
        $fullMemberCode = $memberRow['member_code'] ?? generate_member_code();

        send_app_email(
            $email,
            'Confirm your White House The Gym account',
            "Welcome to White House The Gym, {$fullName}.\n\nYour member ID: {$fullMemberCode}\nMembership: {$plan['name']}\n\nConfirm your account by opening this link:\n{$verificationLink}\n\nThis link expires in 24 hours.\n\nIf you did not request this registration, you can ignore this email."
        );

        login_user([
            'id' => $memberId,
            'name' => $fullName,
            'email' => $email,
            'role' => 'member',
        ]);

        $_SESSION['_pending_verification'] = [
            'email' => $email,
            'link' => $verificationLink,
            'message' => 'Your confirmation link has been prepared. Open it to activate your account.',
        ];

        unset($_SESSION['_old']);
        flash('success', 'Your account has been created. Verify your email to activate your membership.');
        redirect('member/index.php');
    }

    foreach ($errors as $error) {
        flash('error', $error);
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5 animate-in">
                <div class="section-kicker mb-2">Member Registration</div>
                <h1 class="section-title mb-3">Join your second home.</h1>
                <p class="section-copy">Create your member account, choose a membership, and start with a premium onboarding flow built for real results.</p>
                <div class="row g-3 mt-4">
                    <div class="col-6"><div class="counter-card"><div class="counter-card__value">01</div><div class="counter-card__label">Register</div></div></div>
                    <div class="col-6"><div class="counter-card"><div class="counter-card__value">02</div><div class="counter-card__label">Verify</div></div></div>
                    <div class="col-6"><div class="counter-card"><div class="counter-card__value">03</div><div class="counter-card__label">Activate</div></div></div>
                    <div class="col-6"><div class="counter-card"><div class="counter-card__value">04</div><div class="counter-card__label">Train</div></div></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="panel-card animate-in">
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                    <form method="post" enctype="multipart/form-data" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" value="<?= e(old('full_name')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="<?= e(old('email')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" value="<?= e(old('phone')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Gender</label><select name="gender" class="form-select form-select-lg glass-select" required><option value="">Select gender</option><option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option><option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option><option value="other" <?= old('gender') === 'other' ? 'selected' : '' ?>>Other</option></select></div>
                            <div class="col-md-6"><label class="form-label">Date Of Birth</label><input type="date" name="date_of_birth" value="<?= e(old('date_of_birth')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Fitness Goal</label><select name="fitness_goal" class="form-select form-select-lg glass-select" required><option value="">Select goal</option><?php foreach ($fitnessGoals as $value => $label) : ?><option value="<?= e($value) ?>" <?= old('fitness_goal') === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-6"><label class="form-label">Height (cm)</label><input type="number" step="0.01" min="100" max="250" name="height_cm" value="<?= e(old('height_cm')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Weight (kg)</label><input type="number" step="0.01" min="20" max="400" name="weight_kg" value="<?= e(old('weight_kg')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-12"><label class="form-label">Address</label><input type="text" name="address" value="<?= e(old('address')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-12"><label class="form-label">Medical Conditions</label><textarea name="medical_conditions" rows="3" class="form-control form-control-lg glass-textarea" placeholder="Include allergies, injuries, or restrictions"><?= e(old('medical_conditions')) ?></textarea></div>
                            <div class="col-md-6"><label class="form-label">Emergency Contact Name</label><input type="text" name="emergency_contact_name" value="<?= e(old('emergency_contact_name')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Emergency Contact Phone</label><input type="text" name="emergency_contact_phone" value="<?= e(old('emergency_contact_phone')) ?>" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control form-control-lg glass-input" required></div>
                            <div class="col-12"><label class="form-label">Profile Photo</label><input type="file" name="profile_photo" accept="image/png,image/jpeg,image/webp" class="form-control form-control-lg glass-input"></div>
                            <div class="col-12">
                                <label class="form-label d-block mb-2">Select Membership</label>
                                <div class="row g-3">
                                    <?php foreach ($plans as $plan) : ?>
                                        <div class="col-md-4">
                                            <label class="membership-card membership-card--featured d-block h-100">
                                                <input type="radio" name="membership_plan_id" value="<?= e((string) $plan['id']) ?>" class="form-check-input mb-3" <?= (string) old('membership_plan_id', (string) ($plans[0]['id'] ?? '')) === (string) $plan['id'] ? 'checked' : '' ?> required>
                                                <div class="membership-card__meta mb-2"><?= e((string) $plan['name']) ?></div>
                                                <div class="membership-card__price"><?= e(money((float) $plan['price'])) ?></div>
                                                <p class="text-white-50 mt-3 mb-0"><?= e((string) $plan['duration_months']) ?> month membership</p>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Medical Declaration</label>
                                <textarea name="medical_declaration" rows="4" class="form-control form-control-lg glass-textarea" required><?= e(old('medical_declaration', 'I confirm that the information provided is accurate and I understand the risks of training.')) ?></textarea>
                                <div class="form-text text-white-50">Confirm that your health information is accurate and complete.</div>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2 align-items-center mt-2">
                                <button class="btn btn-gold btn-lg">Create My Account</button>
                                <a class="btn btn-outline-light btn-lg" href="<?= e(base_url('login.php')) ?>" data-transition-link>Already have an account?</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>