<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Plans';
$plans = db_all('SELECT * FROM membership_plans ORDER BY is_featured DESC, price ASC, name ASC');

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
                    <div class="eyebrow mb-2">Membership Plans</div>
                    <h1 class="section-title mb-0">Plan catalogue.</h1>
                </div>

                <div class="row g-4">
                    <?php foreach ($plans as $plan) : ?>
                        <div class="col-lg-4">
                            <div class="feature-card animate-in">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h2 class="h4 mb-0"><?= e($plan['name']) ?></h2>
                                    <?php if ((int) $plan['is_featured'] === 1) : ?><span class="badge bg-gold text-dark">Featured</span><?php endif; ?>
                                </div>
                                <div class="stat-value mb-1"><?= e(money($plan['price'])) ?></div>
                                <p class="text-white-50 mb-2"><?= e((string) $plan['duration_months']) ?> months</p>
                                <p class="mb-0 text-white-50"><?= e($plan['description'] ?: 'Luxury membership plan.') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$plans) : ?>
                        <div class="col-12"><div class="panel-card text-center text-white-50 py-5">No plans defined yet.</div></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
