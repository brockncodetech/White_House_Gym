<?php

$member = $member ?? [];
$plans = $plans ?? [];
$isEdit = $isEdit ?? false;
?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" value="<?= e(old('full_name', $member['full_name'] ?? '')) ?>" class="form-control form-control-lg" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= e(old('email', $member['email'] ?? '')) ?>" class="form-control form-control-lg" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="<?= e(old('phone', $member['phone'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" value="<?= e(old('date_of_birth', $member['date_of_birth'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select form-select-lg">
            <?php $gender = old('gender', $member['gender'] ?? ''); ?>
            <option value="">Select</option>
            <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>Male</option>
            <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Female</option>
            <option value="other" <?= $gender === 'other' ? 'selected' : '' ?>>Other</option>
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label">Membership Plan</label>
        <select name="membership_plan_id" class="form-select form-select-lg">
            <option value="">No plan</option>
            <?php $planId = (string) old('membership_plan_id', $member['membership_plan_id'] ?? ''); ?>
            <?php foreach ($plans as $plan) : ?>
                <option value="<?= e((string) $plan['id']) ?>" <?= $planId === (string) $plan['id'] ? 'selected' : '' ?>><?= e($plan['name']) ?> - <?= e(money($plan['price'])) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <input type="text" name="address" value="<?= e(old('address', $member['address'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Emergency Contact Name</label>
        <input type="text" name="emergency_contact_name" value="<?= e(old('emergency_contact_name', $member['emergency_contact_name'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Emergency Contact Phone</label>
        <input type="text" name="emergency_contact_phone" value="<?= e(old('emergency_contact_phone', $member['emergency_contact_phone'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Join Date</label>
        <input type="date" name="join_date" value="<?= e(old('join_date', $member['join_date'] ?? date('Y-m-d'))) ?>" class="form-control form-control-lg" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Expiration Date</label>
        <input type="date" name="expiration_date" value="<?= e(old('expiration_date', $member['expiration_date'] ?? '')) ?>" class="form-control form-control-lg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select form-select-lg">
            <?php $status = old('status', $member['status'] ?? 'pending'); ?>
            <?php foreach (['pending', 'active', 'suspended', 'expired'] as $option) : ?>
                <option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Password<?= $isEdit ? ' (leave blank to keep current)' : '' ?></label>
        <input type="password" name="password" class="form-control form-control-lg" <?= $isEdit ? '' : 'required' ?>>
    </div>
    <div class="col-12">
        <label class="form-label">Profile Photo</label>
        <input type="file" name="profile_photo" class="form-control form-control-lg" accept="image/png,image/jpeg,image/webp">
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="5" class="form-control form-control-lg"><?= e(old('notes', $member['notes'] ?? '')) ?></textarea>
    </div>
</div>
