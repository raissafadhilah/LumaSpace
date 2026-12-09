
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kontak.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$namaKontak = trim($_POST['nama_kontak'] ?? '');
$emailKontak = trim($_POST['email_kontak'] ?? '');
$teleponKontak = trim($_POST['telepon_kontak'] ?? '');

if (!$id) {
    header('Location: ../user/kontak.php?error=notfound');
    exit;
}

if ($namaKontak === '') {
    header('Location: ../user/kontak.php?error=empty');
    exit;
}

if (
    strlen($namaKontak) > 100 ||
    strlen($emailKontak) > 100 ||
    strlen($teleponKontak) > 20
) {
    header('Location: ../user/kontak.php?error=invalid');
    exit;
}

if (
    $emailKontak !== '' &&
    !filter_var($emailKontak, FILTER_VALIDATE_EMAIL)
) {
    header('Location: ../user/kontak.php?error=email');
    exit;
}

if (
    $teleponKontak !== '' &&
    !preg_match('/^[0-9+\-\s]{8,20}$/', $teleponKontak)
) {
    header('Location: ../user/kontak.php?error=phone');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "UPDATE kontak
         SET nama_kontak = :nama_kontak,
             email_kontak = :email_kontak,
             telepon_kontak = :telepon_kontak
         WHERE id = :id AND user_id = :user_id"
    );

    $stmt->execute([
        ':nama_kontak' => $namaKontak,
        ':email_kontak' => $emailKontak ?: null,
        ':telepon_kontak' => $teleponKontak ?: null,
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare(
            "SELECT id FROM kontak
             WHERE id = :id AND user_id = :user_id"
        );

        $check->execute([
            ':id' => $id,
            ':user_id' => $_SESSION['user_id']
        ]);

        if (!$check->fetch()) {
            header('Location: ../user/kontak.php?error=notfound');
            exit;
        }
    }

    header('Location: ../user/kontak.php?success=updated');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header('Location: ../user/kontak.php?error=failed');
    exit;
}
