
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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';


if (
    !$id ||
    $nama_lengkap === '' ||
    $username === '' ||
    $email === '' ||
    $no_hp === ''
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

if ($password !== '' && strlen($password) < 8) {
    header('Location: ../admin/users.php?error=password');
    exit;
}

try {
    $checkUser = $pdo->prepare(
        "SELECT id FROM users
         WHERE id = :id AND role = 'user'"
    );

    $checkUser->execute([':id' => $id]);

    if (!$checkUser->fetch()) {
        header('Location: ../admin/users.php?error=notfound');
        exit;
    }
    $checkDuplicate = $pdo->prepare(
        "SELECT id FROM users
         WHERE (username = :username OR email = :email)
         AND id != :id"
    );

    $checkDuplicate->execute([
        ':username' => $username,
        ':email' => $email,
        ':id' => $id
    ]);

    if ($checkDuplicate->fetch()) {
        header('Location: ../admin/users.php?error=duplicate');
        exit;
    }
    $pdo->beginTransaction();

    if ($password !== '') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "UPDATE users SET
                nama_lengkap = :nama_lengkap,
                username = :username,
                email = :email,
                no_hp = :no_hp,
                password = :password
             WHERE id = :id AND role = 'user'"
        );

        $stmt->execute([
            ':nama_lengkap' => $nama_lengkap,
            ':username' => $username,
            ':email' => $email,
            ':no_hp' => $no_hp,
            ':password' => $hashedPassword,
            ':id' => $id
        ]);

    } else {

        $stmt = $pdo->prepare(
            "UPDATE users SET
                nama_lengkap = :nama_lengkap,
                username = :username,
                email = :email,
                no_hp = :no_hp
             WHERE id = :id AND role = 'user'"
        );

        $stmt->execute([
            ':nama_lengkap' => $nama_lengkap,
            ':username' => $username,
            ':email' => $email,
            ':no_hp' => $no_hp,
            ':id' => $id
        ]);
    }

    $pdo->commit();

    header('Location: ../admin/users.php?success=updated');
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    header('Location: ../admin/users.php?error=failed');
    exit;
}
