
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/profile.php');
    exit;
}

$userId = $_SESSION['user_id'];

$tanggalLahir = $_POST['tanggal_lahir'] ?? null;
$jenisKelamin = $_POST['jenis_kelamin'] ?? null;
$alamat = trim($_POST['alamat'] ?? '');
$bio = trim($_POST['bio'] ?? '');

if (
    ($tanggalLahir !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalLahir)) ||
    !in_array($jenisKelamin, ['', 'Laki-laki', 'Perempuan'], true)
) {
    header('Location: ../user/profile.php?error=invalid');
    exit;
}

$tanggalLahir = $tanggalLahir ?: null;
$jenisKelamin = $jenisKelamin ?: null;

$folderFoto = '../assets/uploads/profiles/';
$fotoBaru = null;

try {
    $stmt = $pdo->prepare(
        "SELECT foto FROM profiles WHERE user_id = :user_id"
    );

    $stmt->execute([':user_id' => $userId]);

    $profile = $stmt->fetch();

    if (!$profile) {
        header('Location: ../user/profile.php?error=failed');
        exit;
    }

    if (
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            header('Location: ../user/profile.php?error=upload');
            exit;
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            header('Location: ../user/profile.php?error=size');
            exit;
        }

        $imageInfo = getimagesize($_FILES['foto']['tmp_name']);

        if ($imageInfo === false) {
            header('Location: ../user/profile.php?error=photo');
            exit;
        }

        $mime = $imageInfo['mime'];

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        if (!isset($allowedTypes[$mime])) {
            header('Location: ../user/profile.php?error=photo');
            exit;
        }

        if (!is_dir($folderFoto)) {
            mkdir($folderFoto, 0755, true);
        }

        $namaFile = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

        if (!move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $folderFoto . $namaFile
        )) {
            header('Location: ../user/profile.php?error=upload');
            exit;
        }

        $fotoBaru = $namaFile;
    }

    if ($fotoBaru !== null) {
        $stmt = $pdo->prepare(
            "UPDATE profiles
             SET foto = :foto,
                 tanggal_lahir = :tanggal_lahir,
                 jenis_kelamin = :jenis_kelamin,
                 alamat = :alamat,
                 bio = :bio
             WHERE user_id = :user_id"
        );

        $stmt->execute([
            ':foto' => $fotoBaru,
            ':tanggal_lahir' => $tanggalLahir,
            ':jenis_kelamin' => $jenisKelamin,
            ':alamat' => $alamat,
            ':bio' => $bio,
            ':user_id' => $userId
        ]);

        $fotoLama = $profile['foto'];

        if ($fotoLama) {
            $pathFotoLama = $folderFoto . basename($fotoLama);

            if (is_file($pathFotoLama)) {
                unlink($pathFotoLama);
            }
        }

    } else {
        $stmt = $pdo->prepare(
            "UPDATE profiles
             SET tanggal_lahir = :tanggal_lahir,
                 jenis_kelamin = :jenis_kelamin,
                 alamat = :alamat,
                 bio = :bio
             WHERE user_id = :user_id"
        );

        $stmt->execute([
            ':tanggal_lahir' => $tanggalLahir,
            ':jenis_kelamin' => $jenisKelamin,
            ':alamat' => $alamat,
            ':bio' => $bio,
            ':user_id' => $userId
        ]);
    }

    header('Location: ../user/profile.php?success=1');
    exit;

} catch (PDOException $e) {
    if ($fotoBaru !== null && is_file($folderFoto . $fotoBaru)) {
        unlink($folderFoto . $fotoBaru);
    }

    error_log($e->getMessage());

    header('Location: ../user/profile.php?error=failed');
    exit;
}
