<?php
if (session_status() === PHP_SESSION_NONE) {
    $secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function admin_get_session_fingerprint(): string {
    return hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
}

function admin_get_login_url(): string {
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/login.php';
}

function admin_is_authenticated(): bool {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        return false;
    }

    if (!isset($_SESSION['admin_fingerprint'])) {
        return false;
    }

    return hash_equals($_SESSION['admin_fingerprint'], admin_get_session_fingerprint());
}

function admin_require_login(): void {
    if (!admin_is_authenticated()) {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }

        session_start();
        header('Location: ' . admin_get_login_url());
        exit;
    }

    if (!empty($_SESSION['admin_id'])) {
        $_SESSION['admin_last_activity'] = time();
    }
}
