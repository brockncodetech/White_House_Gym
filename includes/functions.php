<?php

function app_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }

    return $config;
}

function db_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/database.php';
    }

    return $config;
}

function session_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/session.php';
    }

    return $config;
}

function base_url(string $path = ''): string
{
    $base = app_config()['base_url'];
    return $path === '' ? $base : $base . '/' . ltrim($path, '/');
}

function app_link(string $path = '', array $query = []): string
{
    $url = base_url($path);

    if ($query === []) {
        return $url;
    }

    return $url . '?' . http_build_query($query);
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(): void
{
    if (!is_post()) {
        return;
    }

    $token = input('csrf_token', '');

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = preg_replace('/[^A-Za-z0-9-]+/', '-', $value);
    $value = strtolower(trim((string) $value, '-'));
    return $value !== '' ? $value : 'item';
}

function money(float|int|string $amount): string
{
    return app_config()['currency'] . ' ' . number_format((float) $amount, 2, ',', '.');
}

function format_date(?string $value, string $format = 'd M Y'): string
{
    if (!$value) {
        return '-';
    }

    $date = date_create($value);
    return $date ? $date->format($format) : '-';
}

function safe_filename(string $filename): string
{
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = slugify($name);
    return $extension ? $name . '.' . strtolower($extension) : $name;
}

function allowed_upload(string $filename, array $allowedExtensions): bool
{
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($extension, array_map('strtolower', $allowedExtensions), true);
}

function ensure_directory(string $directory): void
{
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
}

function handle_upload(array $file, string $targetDirectory, array $allowedExtensions, int $maxBytes): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => 'Upload failed.'];
    }

    if (($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'message' => 'File exceeds maximum allowed size.'];
    }

    if (!allowed_upload((string) ($file['name'] ?? ''), $allowedExtensions)) {
        return ['ok' => false, 'message' => 'Invalid file type.'];
    }

    ensure_directory($targetDirectory);
    $safeName = safe_filename((string) $file['name']);
    $targetPath = rtrim($targetDirectory, '/\\') . DIRECTORY_SEPARATOR . uniqid('', true) . '-' . $safeName;

    if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
        return ['ok' => false, 'message' => 'Unable to store uploaded file.'];
    }

    return ['ok' => true, 'path' => $targetPath, 'filename' => basename($targetPath)];
}

function json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function db_all(string $sql, array $params = []): array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();
    return $row === false ? null : $row;
}

function db_run(string $sql, array $params = []): int
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->rowCount();
}

function random_token(int $bytes = 32): string
{
    return bin2hex(random_bytes($bytes));
}

function hash_token(string $token): string
{
    return hash('sha256', $token);
}

function send_app_email(string $to, string $subject, string $message): bool
{
    $config = app_config();
    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/plain; charset=UTF-8',
        'From: ' . $config['name'] . ' <no-reply@' . parse_url($config['base_url'], PHP_URL_HOST) . '>',
    ];

    return @mail($to, $subject, $message, implode("\r\n", $headers));
}

function ensure_member_auth_schema(): void
{
    static $ran = false;

    if ($ran) {
        return;
    }

    $ran = true;

    $rows = db_all('SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table', [
        'table' => 'members',
    ]);

    $existing = array_map(static fn (array $row): string => $row['COLUMN_NAME'], $rows);

    $columns = [
        'fitness_goal' => 'ADD COLUMN fitness_goal VARCHAR(120) NULL',
        'height_cm' => 'ADD COLUMN height_cm DECIMAL(5,2) NULL',
        'weight_kg' => 'ADD COLUMN weight_kg DECIMAL(5,2) NULL',
        'medical_conditions' => 'ADD COLUMN medical_conditions TEXT NULL',
        'medical_declaration' => 'ADD COLUMN medical_declaration TEXT NULL',
        'account_verified_at' => 'ADD COLUMN account_verified_at DATETIME NULL',
        'verification_token_hash' => 'ADD COLUMN verification_token_hash VARCHAR(255) NULL',
        'verification_token_expires_at' => 'ADD COLUMN verification_token_expires_at DATETIME NULL',
        'verification_email_sent_at' => 'ADD COLUMN verification_email_sent_at DATETIME NULL',
        'password_reset_token_hash' => 'ADD COLUMN password_reset_token_hash VARCHAR(255) NULL',
        'password_reset_token_expires_at' => 'ADD COLUMN password_reset_token_expires_at DATETIME NULL',
        'last_login_at' => 'ADD COLUMN last_login_at DATETIME NULL',
    ];

    foreach ($columns as $columnName => $definition) {
        if (!in_array($columnName, $existing, true)) {
            db_run('ALTER TABLE members ' . $definition);
        }
    }
}

function active_membership_plans(): array
{
    return db_all('SELECT id, name, price, duration_months, is_featured FROM membership_plans WHERE status = :status ORDER BY is_featured DESC, price ASC, name ASC', [
        'status' => 'active',
    ]);
}

function generate_member_code(): string
{
    do {
        $code = 'WHG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    } while (db_one('SELECT id FROM members WHERE member_code = :member_code LIMIT 1', ['member_code' => $code]));

    return $code;
}

function generate_invoice_number(): string
{
    return 'INV-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

function member_verification_url(string $email, string $token): string
{
    return base_url('verify-email.php?email=' . rawurlencode($email) . '&token=' . rawurlencode($token));
}

function member_password_reset_url(string $email, string $token): string
{
    return base_url('reset-password.php?email=' . rawurlencode($email) . '&token=' . rawurlencode($token));
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'active', 'paid', 'published' => 'bg-success',
        'inactive', 'expired', 'cancelled', 'hidden', 'archived' => 'bg-secondary',
        'pending', 'new', 'draft' => 'bg-warning text-dark',
        'suspended', 'failed' => 'bg-danger',
        'replied', 'read' => 'bg-info text-dark',
        default => 'bg-light text-dark',
    };
}

function find_member_by_identifier(string $identifier): ?array
{
    $identifier = trim($identifier);

    if ($identifier === '') {
        return null;
    }

    if (ctype_digit($identifier)) {
        $member = db_one('SELECT * FROM members WHERE id = :id AND deleted_at IS NULL LIMIT 1', ['id' => (int) $identifier]);
        if ($member) {
            return $member;
        }
    }

    return db_one('SELECT * FROM members WHERE (member_code = :identifier OR email = :identifier) AND deleted_at IS NULL LIMIT 1', [
        'identifier' => $identifier,
    ]);
}

function latest_open_attendance_for_member(int $memberId): ?array
{
    return db_one('SELECT * FROM attendance WHERE member_id = :member_id AND check_out_at IS NULL ORDER BY check_in_at DESC, id DESC LIMIT 1', [
        'member_id' => $memberId,
    ]);
}

function record_attendance_check_in(int $memberId, string $method = 'manual', ?int $recordedByAdminId = null, string $notes = ''): array
{
    $existing = latest_open_attendance_for_member($memberId);

    if ($existing) {
        return [
            'ok' => true,
            'created' => false,
            'attendance_id' => (int) $existing['id'],
            'message' => 'Member already has an active check-in.',
        ];
    }

    db_run(
        'INSERT INTO attendance (member_id, check_in_at, method, recorded_by_admin_id, notes, created_at, updated_at) VALUES (:member_id, NOW(), :method, :recorded_by_admin_id, :notes, NOW(), NOW())',
        [
            'member_id' => $memberId,
            'method' => $method,
            'recorded_by_admin_id' => $recordedByAdminId,
            'notes' => $notes !== '' ? $notes : null,
        ]
    );

    $attendance = db_one('SELECT * FROM attendance WHERE member_id = :member_id ORDER BY id DESC LIMIT 1', [
        'member_id' => $memberId,
    ]);

    return [
        'ok' => true,
        'created' => true,
        'attendance_id' => $attendance ? (int) $attendance['id'] : null,
        'message' => 'Check-in recorded successfully.',
    ];
}

function record_attendance_check_out(int $attendanceId, ?int $recordedByAdminId = null): array
{
    $attendance = db_one('SELECT * FROM attendance WHERE id = :id LIMIT 1', ['id' => $attendanceId]);

    if (!$attendance) {
        return ['ok' => false, 'message' => 'Attendance record not found.'];
    }

    if (!empty($attendance['check_out_at'])) {
        return ['ok' => true, 'message' => 'Attendance already closed.'];
    }

    db_run(
        'UPDATE attendance SET check_out_at = NOW(), recorded_by_admin_id = COALESCE(:recorded_by_admin_id, recorded_by_admin_id), updated_at = NOW() WHERE id = :id',
        [
            'recorded_by_admin_id' => $recordedByAdminId,
            'id' => $attendanceId,
        ]
    );

    return ['ok' => true, 'message' => 'Check-out recorded successfully.'];
}


