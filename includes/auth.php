<?php

function auth_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function auth_id(): ?int
{
    return isset($_SESSION['auth_user']['id']) ? (int) $_SESSION['auth_user']['id'] : null;
}

function auth_role(): ?string
{
    return $_SESSION['auth_user']['role'] ?? null;
}

function is_logged_in(): bool
{
    return auth_user() !== null;
}

function has_role(string|array $roles): bool
{
    $currentRole = auth_role();
    $roles = is_array($roles) ? $roles : [$roles];
    return $currentRole !== null && in_array($currentRole, $roles, true);
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['auth_user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
}

function logout_user(): void
{
    unset($_SESSION['auth_user']);
    session_regenerate_id(true);
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please sign in to continue.');
        redirect('login.php');
    }
}

function require_role(string|array $roles): void
{
    require_login();

    if (!has_role($roles)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
}

function authenticate_account(string $role, string $email, string $password): ?array
{
    $tables = [
        'admin' => ['table' => 'admins', 'name_columns' => ['full_name', 'name']],
        'member' => ['table' => 'members', 'name_columns' => ['full_name', 'first_name', 'name']],
        'trainer' => ['table' => 'trainers', 'name_columns' => ['full_name', 'name']],
    ];

    if (!isset($tables[$role])) {
        return null;
    }

    $table = $tables[$role]['table'];
    $columns = $tables[$role]['name_columns'];
    $selectColumns = ['id', 'email', 'password_hash', 'status'];

    if ($role === 'member') {
        $selectColumns[] = 'account_verified_at';
        $selectColumns[] = 'member_code';
    }

    foreach ($columns as $column) {
        $selectColumns[] = $column;
    }

    $sql = sprintf('SELECT %s FROM %s WHERE email = :email%s LIMIT 1', implode(', ', array_unique($selectColumns)), $table, $role === 'member' ? ' AND deleted_at IS NULL' : ' AND status = :status');
    $statement = db()->prepare($sql);
    $params = ['email' => $email];

    if ($role !== 'member') {
        $params['status'] = 'active';
    }

    $statement->execute($params);

    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    $name = $user['name'] ?? $user['full_name'] ?? trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));

    return [
        'id' => (int) $user['id'],
        'name' => trim($name) !== '' ? trim($name) : $email,
        'email' => $user['email'],
        'role' => $role,
        'status' => $user['status'] ?? 'active',
        'verified' => $role !== 'member' ? true : !empty($user['account_verified_at']),
    ];
}
