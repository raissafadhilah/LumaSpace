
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

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {

        $error = "Username/email dan password wajib diisi.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users
             WHERE username = ? OR email = ?
             LIMIT 1"
        );

        $stmt->execute([$login, $login]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../dashboard.php");
            exit;

        } else {

            $error = "Username/email atau password salah.";

        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LumaSpace</title>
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
            <h1>Your space.<br>
                <span>Your connections.</span>
            </h1>

            <p>
                A little space to manage your identity,
                connect with people, and keep everything
                beautifully organized.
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
                <h2>Welcome back!</h2>
                <p>Enter your details to access your account.</p>
            </div>

            <?php if (isset($_GET['registered'])): ?>
                <div class="auth-alert success">
                    Account created successfully!
                    Please login to continue.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="auth-alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">

                <div class="form-group">
                    <label>Username or Email</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            name="login"
                            placeholder="Enter your username or email"
                            value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                            autocomplete="username"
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
                            placeholder="Enter your password"
                            autocomplete="current-password"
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

                <button type="submit" class="auth-button">
                    Sign In →
                </button>

            </form>

            <div class="auth-switch">
                Don't have an account?
                <a href="register.php">Create account</a>
            </div>

        </div>

    </section>

</div>

<script src="../assets/js/auth.js"></script>

</body>
</html>
