
<?php

require_once "../config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if (
        $nama === '' || $username === '' ||
        $email === '' || $no_hp === '' ||
        $password === '' || $konfirmasi === ''
    ) {
        $error = "Semua kolom wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $error = "Username minimal 3 karakter dan hanya boleh berisi huruf, angka, dan underscore.";

    } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp)) {
        $error = "Format nomor HP tidak valid.";

    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";

    } else {

        try {

            $check = $pdo->prepare(
                "SELECT id FROM users
                 WHERE username = ? OR email = ?"
            );

            $check->execute([$username, $email]);

            if ($check->fetch()) {
                $error = "Username atau email sudah digunakan.";

            } else {

                $pdo->beginTransaction();

                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $query = "INSERT INTO users
                    (username, password, nama_lengkap, no_hp, email, role)
                    VALUES (?, ?, ?, ?, ?, 'user')";

                $stmt = $pdo->prepare($query);

                $stmt->execute([
                    $username,
                    $hash,
                    $nama,
                    $no_hp,
                    $email
                ]);

                $user_id = $pdo->lastInsertId();

                $profile = $pdo->prepare(
                    "INSERT INTO profiles (user_id) VALUES (?)"
                );

                $profile->execute([$user_id]);

                $pdo->commit();

                header("Location: login.php?registered=1");
                exit;
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Registrasi gagal. Silakan coba kembali.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LumaSpace</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>

<div class="auth-container">

    <section class="auth-visual">

        <div class="auth-logo">
            <div class="logo-mark">L</div>
            <span>LumaSpace</span>
        </div>

        <div class="visual-content">
            <h1>A fresh start.<br>
                <span>A space of your own.</span>
            </h1>

            <p>
                Create your account and become part
                of a community where everything
                starts with a simple connection.
            </p>
        </div>

        <div class="visual-decoration"></div>

        <div class="visual-footer">
            © 2026 LumaSpace. Made with care.
        </div>

    </section>

    <section class="auth-form-side">

        <div class="auth-card">

            <div class="auth-heading">
                <h2>Create account</h2>
                <p>Fill in your details to get started.</p>
            </div>

            <?php if ($error): ?>
                <div class="auth-alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">

                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            name="nama_lengkap"
                            placeholder="Enter your full name"
                            value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            name="username"
                            placeholder="Choose a username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-wrapper">
                        <input
                            type="email"
                            name="email"
                            placeholder="name@example.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            name="no_hp"
                            placeholder="Enter your phone number"
                            value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="password-input"
                            placeholder="Minimum 8 characters"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                        >
                            Show
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            name="konfirmasi_password"
                            id="konfirmasi_password"
                            class="password-input"
                            placeholder="Repeat your password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="konfirmasi_password"
                        >
                            Show
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-button">
                    Create Account →
                </button>

            </form>

            <div class="auth-switch">
                Already have an account?
                <a href="login.php">Sign in</a>
            </div>

        </div>

    </section>

</div>

<script src="../assets/js/auth.js"></script>

</body>
</html>
