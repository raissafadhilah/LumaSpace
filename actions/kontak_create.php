
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kontak.php');
    exit;
}

$userId = $_SESSION['user_id'];

$namaKontak = trim($_POST['nama_kontak'] ?? '');
$emailKontak = trim($_POST['email_kontak'] ?? '');
$teleponKontak = trim($_POST['telepon_kontak'] ?? '');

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
        "INSERT INTO kontak (
            user_id,
            nama_kontak,
            email_kontak,
            telepon_kontak
        ) VALUES (
            :user_id,
            :nama_kontak,
            :email_kontak,
            :telepon_kontak
        )"
    );

    $stmt->execute([
        ':user_id' => $userId,
        ':nama_kontak' => $namaKontak,
        ':email_kontak' => $emailKontak ?: null,
        ':telepon_kontak' => $teleponKontak ?: null
    ]);

    header('Location: ../user/kontak.php?success=created');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header('Location: ../user/kontak.php?error=failed');
    exit;
}
