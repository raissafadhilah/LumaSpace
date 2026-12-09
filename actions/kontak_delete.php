
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kontak.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ../user/kontak.php?error=notfound');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM kontak
         WHERE id = :id AND user_id = :user_id"
    );

    $stmt->execute([
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ]);

    if ($stmt->rowCount() === 0) {
        header('Location: ../user/kontak.php?error=notfound');
        exit;
    }

    header('Location: ../user/kontak.php?success=deleted');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header('Location: ../user/kontak.php?error=failed');
    exit;
}
