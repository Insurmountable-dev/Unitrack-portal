<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.gc_maxlifetime', '7200');
    ini_set('session.cookie_lifetime', '0');

    session_name('UNITRACKSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_cache_limiter('nocache');
    session_start();
}

$baseUrl = '/unitrack-portal';

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token)
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function require_login()
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        global $baseUrl;
        header('Location: ' . $baseUrl . '/auth/login.php');
        exit;
    }
}

function require_role($requiredRole)
{
    require_login();

    if ($_SESSION['role'] !== $requiredRole) {
        global $baseUrl;
        http_response_code(403);
        header('Location: ' . $baseUrl . '/index.php');
        exit;
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
