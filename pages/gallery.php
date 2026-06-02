<?php

require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Gallery';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-7 animate-in">
                <div class="eyebrow mb-2">Gallery</div>
                <h1 class="section-title">Atmosphere, detail, and craftsmanship.</h1>
                <p class="section-copy">Gallery categories and media management are prepared in the database layer for future content uploads and curation.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-in"><div class="panel-card"><h3 class="h5">Reception</h3><p class="mb-0 text-white-50">Warm surfaces, brass accents, and quiet luxury.</p></div></div>
            <div class="col-md-4 animate-in"><div class="panel-card"><h3 class="h5">Training Floor</h3><p class="mb-0 text-white-50">Precision layouts with room to move and perform.</p></div></div>
            <div class="col-md-4 animate-in"><div class="panel-card"><h3 class="h5">Recovery Spaces</h3><p class="mb-0 text-white-50">Controlled lighting and restorative textures.</p></div></div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
