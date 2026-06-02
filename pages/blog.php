<?php

require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Journal';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-7 animate-in">
                <div class="eyebrow mb-2">Club Journal</div>
                <h1 class="section-title">Editorial space for updates and coaching insight.</h1>
                <p class="section-copy">Blog posts are modeled in the database schema so the content platform can expand without restructuring later.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 animate-in"><div class="feature-card"><h3 class="h5">Training Notes</h3><p class="mb-0 text-white-50">Practical coaching content for member education.</p></div></div>
            <div class="col-md-6 animate-in"><div class="feature-card"><h3 class="h5">Club Updates</h3><p class="mb-0 text-white-50">Announcements, events, and seasonal programming.</p></div></div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
