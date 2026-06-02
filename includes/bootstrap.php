<?php

require_once __DIR__ . '/functions.php';

$app = app_config();

date_default_timezone_set($app['timezone']);

if ($app['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

$session = session_config();
session_name($session['name']);
session_set_cookie_params([
    'lifetime' => $session['lifetime'],
    'path' => $session['path'],
    'domain' => $session['domain'],
    'secure' => $session['secure'],
    'httponly' => $session['httponly'],
    'samesite' => $session['samesite'],
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';

ensure_member_auth_schema();
