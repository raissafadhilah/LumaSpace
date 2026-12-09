
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: kontak.php?error=notfound');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, nama_kontak, email_kontak, telepon_kontak
     FROM kontak
     WHERE id = :id AND user_id = :user_id"
);

$stmt->execute([
    ':id' => $id,
    ':user_id' => $_SESSION['user_id']
]);

$kontak = $stmt->fetch();

if (!$kontak) {
    header('Location: kontak.php?error=notfound');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontak - LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h2 {
            margin-bottom: 6px;
        }

        .page-heading p {
            color: #85859a;
            margin: 0;
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            max-width: 750px;
            box-shadow: 0 5px 24px rgba(50, 40, 90, 0.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #45445a;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e2ef;
            border-radius: 10px;
            outline: none;
            font: inherit;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #9b8bd8;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .submit-button,
        .cancel-button {
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .submit-button {
            background: #8170c9;
            color: white;
            border: none;
        }

        .submit-button:hover {
            background: #6d5bb5;
        }

        .cancel-button {
            background: #f1eff7;
            color: #77718e;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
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

            <a href="profile.php" class="nav-link">
                <span>👤</span>
                My Profile
            </a>

            <a href="kontak.php" class="nav-link active">
                <span>📇</span>
                My Contacts
            </a>

            <div class="sidebar-bottom">

                <div class="user-mini">
                    <div class="avatar">U</div>

                    <div>
                        <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>
                        <small>User Account</small>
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
                    <span class="eyebrow">PERSONAL CONTACTS</span>
                    <h1>Edit Kontak</h1>
                    <p>Perbarui informasi kontak yang sudah tersimpan.</p>
                </div>

                <div class="topbar-badge">User Workspace</div>
            </header>

            <section>

                <div class="page-heading">
                    <h2>Contact Information</h2>
                    <p>Ubah informasi kontak sesuai kebutuhan.</p>
                </div>

                <div class="form-card">

                    <form action="../actions/kontak_update.php" method="POST">

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $kontak['id'] ?>"
                        >

                        <div class="form-grid">

                            <div class="form-group full-width">
                                <label for="nama_kontak">Nama Kontak</label>

                                <input
                                    type="text"
                                    id="nama_kontak"
                                    name="nama_kontak"
                                    value="<?= htmlspecialchars($kontak['nama_kontak']) ?>"
                                    maxlength="100"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="email_kontak">Email</label>

                                <input
                                    type="email"
                                    id="email_kontak"
                                    name="email_kontak"
                                    value="<?= htmlspecialchars($kontak['email_kontak'] ?? '') ?>"
                                    maxlength="100"
                                >
                            </div>

                            <div class="form-group">
                                <label for="telepon_kontak">Nomor Telepon</label>

                                <input
                                    type="text"
                                    id="telepon_kontak"
                                    name="telepon_kontak"
                                    value="<?= htmlspecialchars($kontak['telepon_kontak'] ?? '') ?>"
                                    maxlength="20"
                                >
                            </div>

                        </div>

                        <div class="form-actions">

                            <a href="kontak.php" class="cancel-button">
                                Batal
                            </a>

                            <button type="submit" class="submit-button">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </section>

            <footer class="dashboard-footer">
                © <?= date('Y') ?> LumaSpace. Made with care.
            </footer>

        </main>

    </div>

</body>

</html>
