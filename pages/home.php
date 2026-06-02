<?php
$activePlans = db_all("SELECT * FROM membership_plans WHERE status = 'active' ORDER BY price ASC");
?>
<main>
    <!-- SECTION 1: FULL SCREEN CINEMATIC HERO -->
    <section class="hero">
        <div class="hero-video-shell" aria-hidden="true">
            <div class="hero-video-shell__poster"></div>
            <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80">
                <source src="https://assets.mixkit.co/videos/preview/mixkit-man-lifting-weights-in-a-dark-gym-40415-large.mp4" type="video/mp4">
            </video>
            <div class="hero-overlay"></div>
        </div>
        <div class="container hero-inner">
            <div class="row align-items-center g-5 w-100">
                <div class="col-lg-8">
                    <div class="hero-eyebrow animate-in" data-animate="left">
                        <span class="hero-badge-dot"></span>Milan Premium Aesthetics · Private Club
                    </div>
                    <h1 class="hero-title hero-title--cinematic animate-in" data-animate="left">
                        WELCOME TO YOUR SECOND HOME
                    </h1>
                    <p class="hero-copy animate-in" data-animate="left">
                        Where fitness meets luxury lifestyle. A premium private health club for members in Baramati who expect absolute comfort, strict discipline, family warmth, and world-class training.
                    </p>
                    <div class="hero-cta-group animate-in" data-animate="left">
                        <a class="btn btn-gold btn-lg" href="<?= e(base_url('register.php')) ?>" data-transition-link>Join the Club</a>
                        <a class="btn btn-outline-light btn-lg" href="<?= e(base_url('pages/contact.php')) ?>" data-transition-link>Explore Lounge</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: LUXURY BRAND STORY (MAGAZINE LAYOUT) -->
    <section class="magazine-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 animate-in" data-animate="left">
                    <div class="magazine-kicker">The Spirit of White House</div>
                    <h2 class="magazine-title">A silent architectural sanctuary built for results.</h2>
                    <p class="magazine-copy">
                        We believe that a gym should not feel like an industrial warehouse or a transactional factory. It should be a curated extension of your daily life—spacious, warm, and elite. 
                    </p>
                    <p class="text-muted-custom mb-5">
                        Inspired by premium Milanese interior residences, our club balances black matte surfaces, clean marble highlights, and generous breathing room. This is a place where you are greeted by name and supported like family.
                    </p>
                    <a class="btn btn-outline-light" href="<?= e(base_url('pages/about.php')) ?>" data-transition-link>Our Philosophy</a>
                </div>
                <div class="col-lg-7 animate-in" data-animate="right">
                    <div class="editorial-image-frame reveal-card">
                        <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1200&q=80" alt="Premium luxury gym design">
                        <div class="editorial-image-frame__overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: WHY MEMBERS CHOOSE WHITE HOUSE (INTERACTIVE CARDS) -->
    <section class="magazine-section magazine-section--dark">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 animate-in" data-animate="left">
                    <div class="magazine-kicker">Private Member Benefits</div>
                    <h2 class="magazine-title">Crafted around welcome, guidance, and structure.</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 animate-in" data-animate="scale">
                    <div class="glass-luxury-card">
                        <div class="glass-luxury-card__num">01</div>
                        <h3 class="glass-luxury-card__title">Luxury Vibe</h3>
                        <p class="mb-0 text-muted-custom">Curated acoustic rhythms, elite finishes, and an uncrowded atmosphere that allows you to focus completely.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate-in" data-animate="scale">
                    <div class="glass-luxury-card">
                        <div class="glass-luxury-card__num">02</div>
                        <h3 class="glass-luxury-card__title">Family warmth</h3>
                        <p class="mb-0 text-muted-custom">Members are supported by personal concierge routines, making your entry feel like arriving home.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate-in" data-animate="scale">
                    <div class="glass-luxury-card">
                        <div class="glass-luxury-card__num">03</div>
                        <h3 class="glass-luxury-card__title">Strict Discipline</h3>
                        <p class="mb-0 text-muted-custom">Structured training journals, regular assessment markers, and elite coach-led accountability.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate-in" data-animate="scale">
                    <div class="glass-luxury-card">
                        <div class="glass-luxury-card__num">04</div>
                        <h3 class="glass-luxury-card__title">Elite Coaches</h3>
                        <p class="mb-0 text-muted-custom">Certified specialists in body transformation, posture correction, and tailored functional coaching.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: PREMIUM FACILITIES SHOWCASE (ALTERNATING BLEED BLOCKS) -->
    <section class="magazine-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 animate-in" data-animate="left">
                    <div class="magazine-kicker">Signature Zones</div>
                    <h2 class="magazine-title">The anatomy of our training workspace.</h2>
                </div>
            </div>
            
            <div class="row facilities-row align-items-center g-0 mb-5 animate-in" data-animate="up">
                <div class="col-lg-6">
                    <div class="facilities-info-block">
                        <span class="service-pill">Zone 01</span>
                        <h3 class="h2 mb-3">The Strength Floor</h3>
                        <p class="text-muted-custom mb-0">
                            Equipped with custom platforms, heavy duty cages, and hand-selected barbell racks. Designed with generous spatial layouts to offer distraction-free lifting.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="facilities-media-block">
                        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80" alt="The Strength Floor at White House The Gym">
                    </div>
                </div>
            </div>

            <div class="row facilities-row align-items-center g-0 mb-5 animate-in" data-animate="up">
                <div class="col-lg-6 order-lg-2">
                    <div class="facilities-info-block">
                        <span class="service-pill">Zone 02</span>
                        <h3 class="h2 mb-3">Cardio & conditioning</h3>
                        <p class="text-muted-custom mb-0">
                            Equipped with high-performance screens, digital telemetry trackers, and isolated athletic pacing lanes. Train with high focus and real-time biometric metrics.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="facilities-media-block">
                        <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80" alt="Cardio & Conditioning Zone">
                    </div>
                </div>
            </div>

            <div class="row facilities-row align-items-center g-0 animate-in" data-animate="up">
                <div class="col-lg-6">
                    <div class="facilities-info-block">
                        <span class="service-pill">Zone 03</span>
                        <h3 class="h2 mb-3">Recovery & Restoration</h3>
                        <p class="text-muted-custom mb-0">
                            A custom post-workout recovery suite featuring integrated muscle release, localized stretch zones, and posture realignment aids to ensure physical balance.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="facilities-media-block">
                        <img src="https://images.unsplash.com/photo-1549060279-7e168fcee0c2?auto=format&fit=crop&w=1200&q=80" alt="Recovery & Restoration Suite">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5: TRANSFORMATION STORIES (INTERACTIVE SLIDER) -->
    <section class="magazine-section magazine-section--dark">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 animate-in" data-animate="left">
                    <div class="magazine-kicker">Visible Momentum</div>
                    <h2 class="magazine-title">Real discipline, absolute results.</h2>
                    <p class="magazine-copy">
                        We do not offer quick-fixes or temporary trends. We support deep habit transformation. 
                    </p>
                    <p class="text-muted-custom mb-5">
                        Our before-and-after comparison highlights the structured physical transformation of members who stayed consistent on their custom program. Drag the sliding handle to view the precise change.
                    </p>
                    <div class="d-flex gap-3">
                        <a class="btn btn-gold" href="<?= e(base_url('register.php')) ?>" data-transition-link>Start Your Path</a>
                    </div>
                </div>
                <div class="col-lg-7 animate-in" data-animate="right">
                    <!-- Interactive Before & After comparative slider framework -->
                    <div class="before-after-slider" id="beforeAfterSlider">
                        <span class="slider-label slider-label--before">Before</span>
                        <div class="before-after-slider__img">
                            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80" alt="Before physical transformation">
                        </div>
                        <div class="before-after-slider__resize" id="sliderResize">
                            <span class="slider-label slider-label--after">After</span>
                            <img src="https://images.unsplash.com/photo-1546491764-67a5b8fdd3c6?auto=format&fit=crop&w=1200&q=80" alt="After physical transformation">
                        </div>
                        <div class="before-after-slider__handle" id="sliderHandle">
                            <div class="before-after-slider__handle-button">↔</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 6: MEET THE COACHES -->
    <section class="magazine-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 animate-in" data-animate="left">
                    <div class="magazine-kicker">Elite Coaching Staff</div>
                    <h2 class="magazine-title">Guided by precision and empathy.</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 animate-in" data-animate="scale">
                    <div class="coach-card">
                        <div class="coach-card__media">
                            <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?auto=format&fit=crop&w=800&q=80" alt="Strength coach portrait">
                        </div>
                        <div class="coach-card__info">
                            <h3 class="coach-card__title">Marcus Moretti</h3>
                            <span class="coach-card__tag">Strength & Hypertrophy</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate-in" data-animate="scale">
                    <div class="coach-card">
                        <div class="coach-card__media">
                            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80" alt="Transformation coach portrait">
                        </div>
                        <div class="coach-card__info">
                            <h3 class="coach-card__title">Elena Rossini</h3>
                            <span class="coach-card__tag">Habit & Body Composition</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate-in" data-animate="scale">
                    <div class="coach-card">
                        <div class="coach-card__media">
                            <img src="https://images.unsplash.com/photo-1549576490-b0b4831ef60a?auto=format&fit=crop&w=800&q=80" alt="Recovery coach portrait">
                        </div>
                        <div class="coach-card__info">
                            <h3 class="coach-card__title">Davide Ricci</h3>
                            <span class="coach-card__tag">Mobility & Restoration</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 7: MEMBERSHIP EXPERIENCE (LIFESTYLE FIRST, THEN PLANS) -->
    <section class="magazine-section magazine-section--dark">
        <div class="container">
            <div class="row mb-5 align-items-end">
                <div class="col-lg-7 animate-in" data-animate="left">
                    <div class="magazine-kicker">Membership Tiers</div>
                    <h2 class="magazine-title">An investment in your health and daily focus.</h2>
                    <p class="magazine-copy mb-0">
                        We support a low volume, high support model. White House is designed for those who expect clean, uncrowded facilities, welcoming support, and premium performance zones.
                    </p>
                </div>
            </div>
            
            <div class="pricing-grid">
                <?php foreach ($activePlans as $plan) : ?>
                    <?php 
                        $isFeatured = (bool) ($plan['is_featured'] ?? false);
                    ?>
                    <div class="animate-in" data-animate="scale">
                        <div class="pricing-card <?= $isFeatured ? 'pricing-card--popular' : '' ?>">
                            <h3 class="pricing-card__title"><?= e($plan['name']) ?></h3>
                            <div class="pricing-card__price">
                                <?= e(money((float) $plan['price'])) ?>
                                <span>/ <?= e((string) $plan['duration_months']) ?> Months</span>
                            </div>
                            <p class="text-muted-custom small mb-4">
                                <?= e($plan['description'] ?: 'Complete access to the private gym facilities, locker rooms, and support concierge.') ?>
                            </p>
                            <ul class="pricing-card__features">
                                <li>All high performance training floor access</li>
                                <li>Spacious custom strength platforms</li>
                                <li>Complimentary concierge towels & lockers</li>
                                <li>Bespoke recovery suite session access</li>
                                <?php if ($isFeatured) : ?>
                                    <li class="fw-semibold text-white">Monthly biometric tracking & posture checks</li>
                                    <li class="fw-semibold text-white">1 Coached welcome ritual assessment</li>
                                <?php endif; ?>
                            </ul>
                            <div class="mt-auto pt-4">
                                <a class="btn <?= $isFeatured ? 'btn-gold' : 'btn-outline-light' ?> w-100 text-center" href="<?= e(base_url('register.php')) ?>" data-transition-link>Choose Plan</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION 8: LUXURY TESTIMONIALS (CAROUSEL) -->
    <section class="magazine-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-7 animate-in" data-animate="left">
                    <div class="magazine-kicker">Verified Experiences</div>
                    <h2 class="magazine-title">What our community says about their second home.</h2>
                </div>
            </div>
            
            <div id="luxuryTestimonialCarousel" class="carousel slide animate-in" data-bs-ride="carousel" data-animate="scale">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="editorial-testimonial">
                            <div class="editorial-testimonial__quote">
                                "The second home message is real here. It doesn't feel like a standard crowded commercial gym. The environment is calm, refined, and private—it inspires you to give your best effort in every training session."
                            </div>
                            <div class="editorial-testimonial__meta">
                                Rohan Deshmukh · Platinum Elite Member
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="editorial-testimonial">
                            <div class="editorial-testimonial__quote">
                                "Coming from Milan, I expected it to be hard to find a facility with that aesthetic standard. White House has completely exceeded my expectations. The black lacquer, raw stone surfaces, and structured support are outstanding."
                            </div>
                            <div class="editorial-testimonial__meta">
                                Isha Kulkarni · Lifestyle Member
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="editorial-testimonial">
                            <div class="editorial-testimonial__quote">
                                "The trainers coach with empathy, precision, and strict discipline. The physical transformation results speak for themselves, but the mental feeling of belonging to a family is the biggest benefit."
                            </div>
                            <div class="editorial-testimonial__meta">
                                Aarav Patil · Club Standard Member
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev d-none d-md-flex" type="button" data-bs-target="#luxuryTestimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next d-none d-md-flex" type="button" data-bs-target="#luxuryTestimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- SECTION 9: GALLERY EXPERIENCE (MASONRY GRID & LIGHTBOX) -->
    <section class="magazine-section magazine-section--dark">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-7 animate-in" data-animate="left">
                    <div class="magazine-kicker">Visual Rhythm</div>
                    <h2 class="magazine-title">Explore the atmosphere of the club.</h2>
                </div>
            </div>
            
            <div class="masonry-gallery animate-in" data-animate="up">
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=800&q=80" alt="Club interior reception area">
                </div>
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80" alt="Luxury training equipment details">
                </div>
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80" alt="Elite platforms lifting area">
                </div>
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=800&q=80" alt="Cardio conditioning line">
                </div>
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1549060279-7e168fcee0c2?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1549060279-7e168fcee0c2?auto=format&fit=crop&w=800&q=80" alt="Recovery lounge seating area">
                </div>
                <div class="masonry-item" data-src="https://images.unsplash.com/photo-1546491764-67a5b8fdd3c6?auto=format&fit=crop&w=1200&q=80">
                    <img src="https://images.unsplash.com/photo-1546491764-67a5b8fdd3c6?auto=format&fit=crop&w=800&q=80" alt="Locker room and concierge finishes">
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 10: CALL TO ACTION (EMOTIONAL BANNERS) -->
    <section class="magazine-section" style="background-image: linear-gradient(rgba(8,9,10,0.85), rgba(8,9,10,0.85)), url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center; border-bottom: none;">
        <div class="container text-center py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 animate-in" data-animate="scale">
                    <div class="magazine-kicker mb-3" style="justify-content: center;">Join The Family</div>
                    <h2 class="magazine-title-huge mb-4" style="font-size: 4.8rem; line-height: 1;">
                        BECOME PART OF YOUR SECOND HOME
                    </h2>
                    <p class="magazine-copy mx-auto mb-5">
                        We welcome new applications for private membership. Step into a space designed for focus, progress, and mutual respect. Experience the White House difference.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a class="btn btn-gold btn-lg" href="<?= e(base_url('register.php')) ?>" data-transition-link>Submit Application</a>
                        <a class="btn btn-outline-light btn-lg" href="<?= e(base_url('pages/contact.php')) ?>" data-transition-link>Schedule Consultation</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Lightbox Modal container -->
<div class="lightbox-modal" id="galleryLightbox" aria-hidden="true" role="dialog">
    <span class="lightbox-modal__close" id="lightboxClose">&times;</span>
    <div class="lightbox-modal__content">
        <img id="lightboxImage" src="" alt="Full size lightbox review">
    </div>
</div>
