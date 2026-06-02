<?php if (is_logged_in()) : ?>
<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$role = auth_role() ?? 'member';

$links = match ($role) {
    'admin' => [
        ['label' => 'Dashboard', 'href' => base_url('admin/index.php')],
        ['label' => 'Members', 'href' => base_url('admin/members/index.php')],
        ['label' => 'Attendance', 'href' => base_url('admin/attendance.php')],
        ['label' => 'Plans', 'href' => base_url('admin/plans/index.php')],
        ['label' => 'Services', 'href' => base_url('pages/services.php')],
        ['label' => 'Journal', 'href' => base_url('pages/blog.php')],
        ['label' => 'Logout', 'href' => base_url('logout.php')],
    ],
    'trainer' => [
        ['label' => 'Dashboard', 'href' => base_url('trainer/index.php')],
        ['label' => 'Progress', 'href' => base_url('trainer/progress.php')],
        ['label' => 'Members', 'href' => base_url('trainer/members.php')],
        ['label' => 'Support', 'href' => base_url('pages/contact.php')],
        ['label' => 'Logout', 'href' => base_url('logout.php')],
    ],
    default => [
        ['label' => 'Dashboard', 'href' => base_url('member/index.php')],
        ['label' => 'My Plan', 'href' => base_url('member/plan.php')],
        ['label' => 'Attendance', 'href' => base_url('member/attendance.php')],
        ['label' => 'Payments', 'href' => base_url('member/payments.php')],
        ['label' => 'Profile', 'href' => base_url('member/profile.php')],
        ['label' => 'Logout', 'href' => base_url('logout.php')],
    ],
};
?>
<aside class="dashboard-sidebar">
    <div class="dashboard-sidebar__panel">
        <div class="dashboard-sidebar__label">Workspace</div>
        <div class="dashboard-sidebar__brand"><?= e(auth_user()['name']) ?></div>
        <div class="dashboard-sidebar__meta"><?= e(app_config()['name']) ?> &middot; <?= e(strtoupper((string) $role)) ?></div>
        <nav class="dashboard-sidebar__nav" aria-label="Workspace navigation">
            <?php foreach ($links as $link) : ?>
                <?php
                $targetPath = parse_url($link['href'], PHP_URL_PATH) ?: '';
                $isActive = $link['label'] !== 'Logout' && str_contains($currentPath, $targetPath);
                ?>
                <a class="<?= $isActive ? 'dashboard-sidebar__link--active' : '' ?>" href="<?= e($link['href']) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <?= e($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</aside>
<?php endif; ?>

