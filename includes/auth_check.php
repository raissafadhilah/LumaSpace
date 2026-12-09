
<?php

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /LumaSpace/auth/login.php");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        header("Location: /LumaSpace/dashboard.php");
        exit;
    }
}

function requireUser()
{
    requireLogin();

    if ($_SESSION['role'] !== 'user') {
        header("Location: /LumaSpace/dashboard.php");
        exit;
    }
}
