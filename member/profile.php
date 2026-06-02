<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['member', 'admin']);
$pageTitle = 'My Profile';

$member = auth_id() ? db_one('SELECT * FROM members WHERE id = :id AND deleted_at IS NULL LIMIT 1', ['id' => auth_id()]) : null;

$fitnessGoals = [
    'weight-loss' => 'Weight Loss',
    'muscle-gain' => 'Muscle Gain',
    'strength' => 'Strength',
    'endurance' => 'Endurance',
    'mobility' => 'Mobility',
    'general-fitness' => 'General Fitness',
    'athletic-performance' => 'Athletic Performance',
];

if (is_post() && $member) {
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

    $errors = [];

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (db_one('SELECT id FROM members WHERE email = :email AND id <> :id AND deleted_at IS NULL LIMIT 1', ['email' => $email, 'id' => (int) $member['id']])) {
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

    if ($password !== '') {
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $passwordConfirmation) {
            $errors[] = 'Passwords do not match.';
        }
    }

    $photoPath = $member['profile_photo'];
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload = handle_upload($_FILES['profile_photo'], __DIR__ . '/../uploads/members', ['jpg', 'jpeg', 'png', 'webp'], app_config()['upload_max_bytes']);
        if (!$upload['ok']) {
            $errors[] = $upload['message'];
        } else {
            $photoPath = 'uploads/members/' . $upload['filename'];
            if ($member['profile_photo'] && file_exists(__DIR__ . '/../' . $member['profile_photo'])) {
                @unlink(__DIR__ . '/../' . $member['profile_photo']);
            }
        }
    }

    if ($errors === []) {
        $params = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'gender' => $gender,
            'date_of_birth' => $dateOfBirth,
            'address' => $address,
            'fitness_goal' => $fitnessGoals[$fitnessGoal],
            'height_cm' => (float) $heightCm,
            'weight_kg' => (float) $weightKg,
            'medical_conditions' => $medicalConditions !== '' ? $medicalConditions : null,
            'emergency_contact_name' => $emergencyContactName,
            'emergency_contact_phone' => $emergencyContactPhone,
            'profile_photo' => $photoPath,
            'id' => (int) $member['id'],
        ];

        $sql = 'UPDATE members SET 
                full_name = :full_name, 
                email = :email, 
                phone = :phone, 
                gender = :gender, 
                date_of_birth = :date_of_birth, 
                address = :address, 
                fitness_goal = :fitness_goal, 
                height_cm = :height_cm, 
                weight_kg = :weight_kg, 
                medical_conditions = :medical_conditions, 
                emergency_contact_name = :emergency_contact_name, 
                emergency_contact_phone = :emergency_contact_phone, 
                profile_photo = :profile_photo,
                updated_at = NOW()';

        if ($password !== '') {
            $sql .= ', password_hash = :password_hash';
            $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id = :id';
        db_run($sql, $params);

        $_SESSION['auth_user']['name'] = $fullName;
        $_SESSION['auth_user']['email'] = $email;
        unset($_SESSION['_old']);
        flash('success', 'Profile updated successfully.');
        redirect('member/profile.php');
    }

    foreach ($errors as $error) {
        flash('error', $error);
    }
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
                    <div class="eyebrow mb-2">Member Workspace</div>
                    <h1 class="section-title mb-3">Profile Management.</h1>
                    <p class="section-copy">Keep your details, contact info, health records, and security details completely up to date.</p>
                </div>

                <?php if ($error = flash('error')): ?><div class="alert alert-danger mb-4"><?= e($error) ?></div><?php endif; ?>
                <?php if ($success = flash('success')): ?><div class="alert alert-success mb-4"><?= e($success) ?></div><?php endif; ?>

                <?php if ($member) : ?>
                    <form method="post" enctype="multipart/form-data" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <div class="row g-4">
                            <!-- Left Column: Personal details & Emergency contact -->
                            <div class="col-xl-8">
                                <div class="content-panel animate-in mb-4">
                                    <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Personal Details</h2>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="full_name" value="<?= e(old('full_name', $member['full_name'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" value="<?= e(old('email', $member['email'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone</label>
                                            <input type="text" name="phone" value="<?= e(old('phone', $member['phone'] ?? '')) ?>" class="form-control form-control-lg glass-input">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <select name="gender" class="form-select form-select-lg glass-select" required>
                                                <option value="">Select gender</option>
                                                <option value="male" <?= old('gender', $member['gender']) === 'male' ? 'selected' : '' ?>>Male</option>
                                                <option value="female" <?= old('gender', $member['gender']) === 'female' ? 'selected' : '' ?>>Female</option>
                                                <option value="other" <?= old('gender', $member['gender']) === 'other' ? 'selected' : '' ?>>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Date Of Birth</label>
                                            <input type="date" name="date_of_birth" value="<?= e(old('date_of_birth', $member['date_of_birth'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Address</label>
                                            <input type="text" name="address" value="<?= e(old('address', $member['address'] ?? '')) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-panel animate-in mb-4">
                                    <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Emergency Contact</h2>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Contact Name</label>
                                            <input type="text" name="emergency_contact_name" value="<?= e(old('emergency_contact_name', $member['emergency_contact_name'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Contact Phone</label>
                                            <input type="text" name="emergency_contact_phone" value="<?= e(old('emergency_contact_phone', $member['emergency_contact_phone'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-panel animate-in mb-4">
                                    <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Security & Password</h2>
                                    <p class="text-white-50 small mb-3">Leave blank if you do not want to change your current password.</p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">New Password</label>
                                            <input type="password" name="password" class="form-control form-control-lg glass-input" placeholder="Min 8 characters">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Confirm New Password</label>
                                            <input type="password" name="password_confirmation" class="form-control form-control-lg glass-input" placeholder="Repeat password">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Photo & Health -->
                            <div class="col-xl-4">
                                <div class="content-panel animate-in mb-4 text-center">
                                    <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Profile Image</h2>
                                    <div class="d-flex flex-column align-items-center gap-3">
                                        <div class="home-image-frame" style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 3px solid var(--gold, #C5A880);">
                                            <img src="<?= e($member['profile_photo'] ? base_url($member['profile_photo']) : asset_url('images/placeholder-avatar.jpg')) ?>" alt="Current Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div class="w-100">
                                            <label class="form-label small text-white-50">Upload New Photo (PNG, JPG, WEBP)</label>
                                            <input type="file" name="profile_photo" accept="image/png,image/jpeg,image/webp" class="form-control glass-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="content-panel animate-in mb-4">
                                    <h2 class="h4 gold-text mb-3 pb-2 border-bottom border-secondary">Health & Fitness</h2>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Fitness Goal</label>
                                            <select name="fitness_goal" class="form-select form-select-lg glass-select" required>
                                                <option value="">Select goal</option>
                                                <?php foreach ($fitnessGoals as $value => $label) : ?>
                                                    <?php 
                                                        $isSelected = (old('fitness_goal', $member['fitness_goal']) === $value || old('fitness_goal', $member['fitness_goal']) === $label);
                                                    ?>
                                                    <option value="<?= e($value) ?>" <?= $isSelected ? 'selected' : '' ?>><?= e($label) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Height (cm)</label>
                                            <input type="number" step="0.01" min="100" max="250" name="height_cm" value="<?= e(old('height_cm', $member['height_cm'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Weight (kg)</label>
                                            <input type="number" step="0.01" min="20" max="400" name="weight_kg" value="<?= e(old('weight_kg', $member['weight_kg'])) ?>" class="form-control form-control-lg glass-input" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Medical Conditions</label>
                                            <textarea name="medical_conditions" rows="3" class="form-control glass-textarea" placeholder="Injuries, conditions, etc."><?= e(old('medical_conditions', $member['medical_conditions'])) ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small text-white-50">Medical Declaration</label>
                                            <div class="p-2 border border-secondary rounded bg-dark-subtle small text-white-50" style="max-height: 80px; overflow-y: auto;">
                                                <?= e($member['medical_declaration'] ?: 'No declaration recorded.') ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="col-12 text-end mt-2">
                                <button type="submit" class="btn btn-gold btn-lg px-5">Save My Changes</button>
                            </div>
                        </div>
                    </form>
                <?php else : ?>
                    <p class="section-copy mb-0">No member profile is linked to this account.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
