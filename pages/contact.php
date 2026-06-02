<?php

require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Contact';

if (is_post()) {
    verify_csrf_token();
    $_SESSION['_old'] = $_POST;

    $name = trim((string) input('name', ''));
    $email = trim((string) input('email', ''));
    $subject = trim((string) input('subject', ''));
    $message = trim((string) input('message', ''));

    if ($name === '' || $email === '' || $message === '') {
        flash('error', 'Please complete all required fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please provide a valid email address.');
    } else {
        $statement = db()->prepare('INSERT INTO inquiries (full_name, email, subject, message, status, created_at, updated_at) VALUES (:full_name, :email, :subject, :message, :status, NOW(), NOW())');
        $statement->execute([
            'full_name' => $name,
            'email' => $email,
            'subject' => $subject ?: 'General Inquiry',
            'message' => $message,
            'status' => 'new',
        ]);

        unset($_SESSION['_old']);
        flash('success', 'Your inquiry has been sent to the club team.');
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="section-block section-block--luxury">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5 animate-in">
                <div class="eyebrow mb-2">Contact</div>
                <h1 class="section-title">Book a private visit.</h1>
                <p class="section-copy">Use the form to request membership details, a walkthrough, or partnership information.</p>
            </div>
            <div class="col-lg-7 animate-in">
                <div class="panel-card">
                    <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                    <form method="post" data-validate="true" novalidate>
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" name="name" value="<?= e(old('name')) ?>" class="form-control form-control-lg" placeholder="Full name" required></div>
                            <div class="col-md-6"><input type="email" name="email" value="<?= e(old('email')) ?>" class="form-control form-control-lg" placeholder="Email" required></div>
                            <div class="col-12"><input type="text" name="subject" value="<?= e(old('subject')) ?>" class="form-control form-control-lg" placeholder="Subject"></div>
                            <div class="col-12"><textarea name="message" class="form-control form-control-lg" rows="6" placeholder="Message" required><?= e(old('message')) ?></textarea></div>
                            <div class="col-12"><button class="btn btn-gold btn-lg px-4">Send Inquiry</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
