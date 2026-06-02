<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$dashboardPath = match (auth_role()) {
    'admin' => 'admin/index.php',
    'trainer' => 'trainer/index.php',
    default => 'member/index.php',
};
$navItems = [
    ['label' => 'Home', 'href' => 'index.php', 'match' => 'index.php'],
    ['label' => 'Services', 'href' => 'pages/services.php', 'match' => 'pages/services.php'],
    ['label' => 'Gallery', 'href' => 'pages/gallery.php', 'match' => 'pages/gallery.php'],
    ['label' => 'Journal', 'href' => 'pages/blog.php', 'match' => 'pages/blog.php'],
    ['label' => 'Contact', 'href' => 'pages/contact.php', 'match' => 'pages/contact.php'],
];
?>
<nav class="navbar navbar-expand-lg navbar-dark luxury-nav sticky-top" aria-label="Primary navigation">
    <div class="container-fluid container-xxl">
        <a class="navbar-brand brand-mark" href="<?= e(base_url('index.php')) ?>" data-transition-link aria-label="<?= e(app_config()['name']) ?> home">
            <span class="brand-mark__title"><?= e(app_config()['name']) ?></span>
            <span class="brand-mark__subtitle"><?= e(app_config()['brand_message']) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <?php foreach ($navItems as $item) : ?>
                    <?php
                    $active = str_contains($currentPath, $item['match'])
                        || ($item['match'] === 'index.php' && preg_match('#/WhiteGym/?$#', $currentPath));
                    ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active ? 'active' : '' ?>" href="<?= e(base_url($item['href'])) ?>" <?= $active ? 'aria-current="page"' : '' ?> data-transition-link>
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <?php if (is_logged_in()) : ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm nav-action" href="<?= e(base_url($dashboardPath)) ?>" data-transition-link>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gold btn-sm nav-action" href="<?= e(base_url('logout.php')) ?>">Sign Out</a>
                    </li>
                <?php else : ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm nav-action" href="<?= e(base_url('login.php')) ?>" data-transition-link>Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gold btn-sm nav-action" href="<?= e(base_url('register.php')) ?>" data-transition-link>Join Now</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div id="mainContent" class="skip-target" tabindex="-1"></div>
