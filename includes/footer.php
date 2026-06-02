<footer class="site-footer">
    <div class="container-fluid container-xxl">
        <div class="site-footer__grid">
            <div>
                <div class="footer-title"><?= e(app_config()['name']) ?></div>
                <p class="footer-copy mb-0">A premium fitness workspace built around coaching, comfort, and consistency.</p>
            </div>
            <div class="site-footer__links" aria-label="Footer links">
                <a href="<?= e(base_url('pages/services.php')) ?>" data-transition-link>Services</a>
                <a href="<?= e(base_url('pages/contact.php')) ?>" data-transition-link>Visit</a>
                <a href="<?= e(base_url('register.php')) ?>" data-transition-link>Join</a>
                <a href="<?= e(base_url('login.php')) ?>" data-transition-link>Member Access</a>
            </div>
            <div class="footer-copy site-footer__meta">
                <span>Open daily</span>
                <span>6:00 AM - 10:00 PM</span>
                <span>&copy; <?= date('Y') ?> <?= e(app_config()['name']) ?></span>
            </div>
        </div>
    </div>
</footer>
<a class="whatsapp-fab" href="https://wa.me/919876543210?text=Hello%20White%20House%20The%20Gym" target="_blank" rel="noreferrer" aria-label="Chat on WhatsApp">
    <span class="whatsapp-fab__icon">WA</span>
    <span class="whatsapp-fab__label">Chat with us</span>
</a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset_url('js/main.js')) ?>?v=<?= time() ?>"></script>
</body>
</html>

