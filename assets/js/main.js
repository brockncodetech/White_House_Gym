// ENCAPSULATE IN READYSTATE-SAFE INITIALIZATION TO PREVENT ANIMATION LOCKS
const initApp = () => {
    // 1. PAGE TRANSITIONS
    const siteTransition = document.getElementById('siteTransition');
    const mainContent = document.querySelector('main');
    const nav = document.querySelector('.luxury-nav');

    if (mainContent && !document.getElementById('mainContent')) {
        mainContent.setAttribute('id', 'mainContent');
        mainContent.setAttribute('tabindex', '-1');
    }

    const syncNavState = () => {
        if (!nav) {
            return;
        }

        nav.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    syncNavState();
    window.addEventListener('scroll', syncNavState, { passive: true });

    // Immediately ensure transition is clean on load
    if (siteTransition) {
        siteTransition.classList.remove('is-active');
    }

    // Safeguard back-forward cache loads
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            if (siteTransition) {
                siteTransition.classList.remove('is-active');
            }
        }
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-transition-link]');
        if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('http') || href.includes('#')) {
            return;
        }

        event.preventDefault();
        if (siteTransition) {
            siteTransition.classList.add('is-active');
        }
        window.setTimeout(() => {
            window.location.href = href;
        }, 280);
    });

    window.addEventListener('beforeunload', () => {
        if (siteTransition) {
            siteTransition.classList.add('is-active');
        }
    });

    // 2. FORM SUBMIT FEEDBACK
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"], button:not([type])');

            if (!submitButton || submitButton.dataset.loadingApplied === 'true') {
                return;
            }

            submitButton.dataset.loadingApplied = 'true';
            submitButton.dataset.originalText = submitButton.textContent.trim();
            submitButton.classList.add('is-loading');
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.textContent = 'Working...';
        });
    });

    // 3. ANIMATED PROGRESSIVE SCROLL REVEALS
    const animatedNodes = document.querySelectorAll('.animate-in');

    if ('IntersectionObserver' in window && animatedNodes.length) {
        const observer = new IntersectionObserver((entries, instance) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    instance.unobserve(entry.target);
                }
            });
        }, { threshold: 0.02 });

        animatedNodes.forEach((node) => observer.observe(node));
    } else {
        animatedNodes.forEach((node) => node.classList.add('is-visible'));
    }

    // 4. TELEMETRY WIDGET NUMBER COUNTERS
    const counters = document.querySelectorAll('[data-counter]');
    if ('IntersectionObserver' in window && counters.length) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const node = entry.target;
                const targetValue = parseFloat(node.getAttribute('data-counter') || '0');
                const suffix = node.getAttribute('data-counter-suffix') || '';
                const prefix = node.getAttribute('data-counter-prefix') || '';
                const decimals = parseInt(node.getAttribute('data-counter-decimals') || '0', 10);
                const duration = 1500;
                const startTime = performance.now();

                const animate = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 4); // Cubic ease out
                    const value = targetValue * eased;
                    node.textContent = `${prefix}${decimals > 0 ? value.toFixed(decimals) : Math.round(value)}${suffix}`;

                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                };

                requestAnimationFrame(animate);
                observer.unobserve(node);
            });
        }, { threshold: 0.2 });

        counters.forEach((node) => counterObserver.observe(node));
    }

    // 5. INTERACTIVE BEFORE-AND-AFTER SLIDER COMPARISON
    const beforeAfterSlider = document.getElementById('beforeAfterSlider');
    const sliderResize = document.getElementById('sliderResize');
    const sliderHandle = document.getElementById('sliderHandle');

    if (beforeAfterSlider && sliderResize && sliderHandle) {
        const moveSlider = (clientX) => {
            const rect = beforeAfterSlider.getBoundingClientRect();
            const positionX = clientX - rect.left;
            let percentage = (positionX / rect.width) * 100;

            // Boundaries constrain
            if (percentage < 0) percentage = 0;
            if (percentage > 100) percentage = 100;

            sliderResize.style.width = `${percentage}%`;
            sliderHandle.style.left = `${percentage}%`;
        };

        // Mouse drag interaction
        let isDragging = false;

        beforeAfterSlider.addEventListener('mousedown', (e) => {
            isDragging = true;
            moveSlider(e.clientX);
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            moveSlider(e.clientX);
        });

        // Touch gestures interaction
        beforeAfterSlider.addEventListener('touchstart', (e) => {
            isDragging = true;
            if (e.touches && e.touches[0]) {
                moveSlider(e.touches[0].clientX);
            }
        }, { passive: true });

        window.addEventListener('touchend', () => {
            isDragging = false;
        });

        window.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            if (e.touches && e.touches[0]) {
                moveSlider(e.touches[0].clientX);
            }
        }, { passive: true });
    }

    // 6. MASONRY GALLERY LUXURY LIGHTBOX MODAL
    const masonryItems = document.querySelectorAll('.masonry-item');
    const galleryLightbox = document.getElementById('galleryLightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxClose = document.getElementById('lightboxClose');

    if (masonryItems.length && galleryLightbox && lightboxImage) {
        masonryItems.forEach((item) => {
            item.addEventListener('click', () => {
                const fullSrc = item.getAttribute('data-src') || '';
                if (!fullSrc) return;

                lightboxImage.setAttribute('src', fullSrc);
                galleryLightbox.classList.add('is-active');
                galleryLightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden'; // Lock body scrolling
            });
        });

        const closeLightbox = () => {
            galleryLightbox.classList.remove('is-active');
            galleryLightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = ''; // Unlock body scrolling
            window.setTimeout(() => {
                lightboxImage.setAttribute('src', ''); // Clear source
            }, 300);
        };

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        // Close on overlay outer click
        galleryLightbox.addEventListener('click', (e) => {
            if (e.target === galleryLightbox) {
                closeLightbox();
            }
        });

        // Close on Escape key press
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && galleryLightbox.classList.contains('is-active')) {
                closeLightbox();
            }
        });
    }
};

// ReadyState timing fallback execution
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
