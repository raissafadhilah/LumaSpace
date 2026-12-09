<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once "../includes/csrf.php";

requireAdmin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: users.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, username, nama_lengkap, email, no_hp
     FROM users
     WHERE id = :id AND role = 'user'"
);

$stmt->execute([':id' => $id]);

$user = $stmt->fetch();

if (!$user) {
    header('Location: users.php?error=notfound');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .edit-content {
            padding: 32px;
            max-width: 900px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading p {
            color: #85859a;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 24px rgba(50, 40, 90, 0.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #45445a;
        }

        .form-group input {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 15px;
            border: 1px solid #e5e2ef;
            border-radius: 12px;
            font: inherit;
            outline: none;
        }

        .form-group input:focus {
            border-color: #9b8bd8;
        }

        .form-note {
            color: #9291a3;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-cancel,
        .btn-submit {
            padding: 12px 22px;
            border-radius: 12px;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #f2f0f7;
            color: #68647a;
        }

        .btn-submit {
            border: none;
            background: #8170c9;
            color: white;
        }

        .btn-submit:hover {
            background: #6d5bb5;
        }

        @media (max-width: 650px) {
            .edit-content {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-container">

        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">L</div>
                <span>LumaSpace</span>
            </div>

            <p class="sidebar-label">MENU UTAMA</p>

            <a href="dashboard.php" class="nav-link">
                <span>🏠</span>
                Dashboard
            </a>

            <a href="users.php" class="nav-link active">
                <span>👥</span>
                Data User
            </a>

            <div class="sidebar-bottom">

                <div class="user-mini">
                    <div class="avatar">A</div>

                    <div>
                        <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>
                        <small>Administrator</small>
                    </div>
                </div>

                <a href="../auth/logout.php" class="logout-link">
                    Logout ↗
                </a>

            </div>

        </aside>
        <main class="main-content">

            <header class="topbar">
                <div>
                    <span class="eyebrow">USER MANAGEMENT</span>
                    <h1>Edit User</h1>
                    <p>Perbarui informasi akun pengguna LumaSpace.</p>
                </div>

                <div class="topbar-badge">Admin Workspace</div>
            </header>

            <div class="edit-content">

                <div class="page-heading">
                    <h2>Edit Informasi User</h2>
                    <p>Ubah informasi akun sesuai kebutuhan.</p>
                </div>

                <div class="form-card">

                    <form action="../actions/user_update.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">

                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $user['id']) ?>">

                        <div class="form-grid">

                            <div class="form-group full">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap"
                                    value="<?= htmlspecialchars($user['nama_lengkap']) ?>" maxlength="100" required>
                            </div>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username"
                                    value="<?= htmlspecialchars($user['username']) ?>" minlength="3" maxlength="50"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>" maxlength="100" required>
                            </div>

                            <div class="form-group full">
                                <label for="no_hp">Nomor HP</label>
                                <input type="tel" id="no_hp" name="no_hp"
                                    value="<?= htmlspecialchars($user['no_hp']) ?>" maxlength="20" required>
                            </div>

                            <div class="form-group full">
                                <label for="password">Password Baru (Opsional)</label>
                                <input type="password" id="password" name="password"
                                    placeholder="Kosongkan jika tidak ingin mengganti" minlength="8">

                                <span class="form-note">
                                    Password lama tetap digunakan jika kolom ini dikosongkan.
                                </span>
                            </div>

                        </div>

                        <div class="form-actions">

                            <a href="users.php" class="btn-cancel">
                                Batal
                            </a>

                            <button type="submit" class="btn-submit">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <footer class="dashboard-footer">
                © <?= date('Y') ?> LumaSpace. Made with care.
            </footer>

        </main>

    </div>

</body>

</html>