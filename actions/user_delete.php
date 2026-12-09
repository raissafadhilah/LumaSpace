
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

if (!$id) {
    header('Location: ../admin/users.php?error=notfound');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE id = :id AND role = 'user'"
    );

    $stmt->execute([':id' => $id]);

    $user = $stmt->fetch();

    if (!$user) {
        header('Location: ../admin/users.php?error=notfound');
        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM users WHERE id = :id AND role = 'user'"
    );

    $stmt->execute([':id' => $id]);

    header('Location: ../admin/users.php?success=deleted');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header('Location: ../admin/users.php?error=failed');
    exit;
}
