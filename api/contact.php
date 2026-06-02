<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

verify_csrf_token();

$name = trim((string) input('name', ''));
$email = trim((string) input('email', ''));
$subject = trim((string) input('subject', ''));
$message = trim((string) input('message', ''));

if ($name === '' || $email === '' || $message === '') {
    json_response(['ok' => false, 'message' => 'Please complete all required fields.'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'message' => 'Please provide a valid email address.'], 422);
}

try {
    $statement = db()->prepare('INSERT INTO inquiries (full_name, email, subject, message, status, created_at, updated_at) VALUES (:full_name, :email, :subject, :message, :status, NOW(), NOW())');
    $statement->execute([
        'full_name' => $name,
        'email' => $email,
        'subject' => $subject ?: 'General Inquiry',
        'message' => $message,
        'status' => 'new',
    ]);
} catch (Throwable $throwable) {
    if (app_config()['debug']) {
        throw $throwable;
    }

    json_response(['ok' => false, 'message' => 'Unable to submit inquiry right now.'], 500);
}

json_response(['ok' => true, 'message' => 'Inquiry submitted successfully.']);
