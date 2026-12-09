
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once "../includes/csrf.php";

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/users.php');
    exit;
}
verifyCsrfToken();

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

if (
    $nama_lengkap === '' ||
    $username === '' ||
    $email === '' ||
    $no_hp === '' ||
    $password === '' ||
    $konfirmasi_password === ''
) {
    header('Location: ../admin/users.php?error=empty');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../admin/users.php?error=email');
    exit;
}

if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
    header('Location: ../admin/users.php?error=username');
    exit;
}

if (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp)) {
    header('Location: ../admin/users.php?error=phone');
    exit;
}

if (strlen($password) < 8) {
    header('Location: ../admin/users.php?error=password');
    exit;
}

if ($password !== $konfirmasi_password) {
    header('Location: ../admin/users.php?error=confirmation');
    exit;
}

try {
    $check = $pdo->prepare(
        "SELECT id FROM users
         WHERE username = :username OR email = :email"
    );

    $check->execute([
        ':username' => $username,
        ':email' => $email
    ]);

    if ($check->fetch()) {
        header('Location: ../admin/users.php?error=duplicate');
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (username, password, nama_lengkap, no_hp, email, role)
        VALUES
        (:username, :password, :nama_lengkap, :no_hp, :email, 'user')"
    );

    $stmt->execute([
        ':username' => $username,
        ':password' => $hashedPassword,
        ':nama_lengkap' => $nama_lengkap,
        ':no_hp' => $no_hp,
        ':email' => $email
    ]);
    $user_id = $pdo->lastInsertId();
    $profile = $pdo->prepare(
        "INSERT INTO profiles (user_id) VALUES (:user_id)"
    );

    $profile->execute([
        ':user_id' => $user_id
    ]);

    $pdo->commit();

    header('Location: ../admin/users.php?success=created');
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    header('Location: ../admin/users.php?error=failed');
    exit;
}
