
<?php

require_once "includes/auth_check.php";

requireLogin();

if ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

if ($_SESSION['role'] === 'user') {
    header("Location: user/dashboard.php");
    exit;
}

session_destroy();

header("Location: auth/login.php");
exit;
