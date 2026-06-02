<?php

if (!function_exists('app_config')) {
    require_once __DIR__ . '/bootstrap.php';
}

$pageTitle = $pageTitle ?? app_config()['name'];
$bodyClass = $bodyClass ?? 'page-shell';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B0B0B">
    <title><?= e($pageTitle) ?> | <?= e(app_config()['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset_url('css/styles.css')) ?>?v=<?= time() ?>" rel="stylesheet">
</head>
<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#mainContent">Skip to main content</a>
    <div class="site-transition" id="siteTransition" aria-hidden="true"></div>
