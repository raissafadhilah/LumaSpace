<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireAdmin();

$search = trim($_GET['search'] ?? '');

$sql = "SELECT
            id,
            username,
            nama_lengkap,
            email,
            no_hp,
            created_at
        FROM users
        WHERE role = 'user'";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        nama_lengkap LIKE :nama
        OR username LIKE :username
        OR email LIKE :email
    )";

    $keyword = "%{$search}%";

    $params = [
        ':nama' => $keyword,
        ':username' => $keyword,
        ':email' => $keyword
    ];
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .users-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .users-heading h2 {
            margin-bottom: 6px;
        }

        .users-heading p {
            color: #85859a;
            margin: 0;
        }

        .add-user-button {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 12px;
            background: #8170c9;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .add-user-button:hover {
            background: #6d5bb5;
            transform: translateY(-2px);
        }

        .alert-success,
        .alert-error {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #e8f8ef;
            color: #27794a;
        }

        .alert-error {
            background: #fff0f0;
            color: #b74747;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }

        .search-form input {
            width: 100%;
            max-width: 360px;
            padding: 12px 16px;
            border: 1px solid #e5e2ef;
            border-radius: 12px;
            outline: none;
            font: inherit;
        }

        .search-form input:focus {
            border-color: #9b8bd8;
        }

        .search-form button {
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            background: #8170c9;
            color: white;
            cursor: pointer;
            font: inherit;
        }

        .users-table-wrapper {
            background: white;
            border-radius: 18px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 5px 24px rgba(50, 40, 90, 0.05);
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        .users-table th,
        .users-table td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #f0eef5;
            font-size: 14px;
        }

        .users-table th {
            color: #85859a;
            font-weight: 600;
        }

        .users-table td {
            color: #45445a;
        }

        .user-number {
            color: #9b8bd8;
            font-weight: 700;
        }

        .edit-button {
            display: inline-block;
            padding: 8px 14px;
            background: #eeeafa;
            color: #7462b7;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .edit-button:hover {
            background: #ded7f5;
        }

        .empty-data {
            text-align: center !important;
            padding: 35px !important;
            color: #999 !important;
        }

        .result-info {
            color: #85859a;
            font-size: 13px;
            margin-bottom: 14px;
        }

        @media (max-width: 768px) {
            .search-form {
                flex-wrap: wrap;
            }

            .search-form input {
                max-width: 100%;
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
                    <h1>Data User</h1>
                    <p>Kelola dan pantau seluruh akun pengguna LumaSpace.</p>
                </div>

                <div class="topbar-badge">Admin Workspace</div>
            </header>

            <section class="table-section">

                <div class="users-heading">
                    <div>
                        <h2>All Users</h2>
                        <p>Daftar seluruh akun pengguna yang terdaftar.</p>
                    </div>

                    <a href="user_create.php" class="add-user-button">
                        + Tambah User
                    </a>
                </div>


                <?php if (isset($_GET['success'])): ?>

                    <?php if ($_GET['success'] === 'created'): ?>
                        <div class="alert-success">
                            User berhasil ditambahkan!
                        </div>
                    <?php elseif ($_GET['success'] === 'updated'): ?>
                        <div class="alert-success">
                            Data user berhasil diperbarui!
                        </div>
                    <?php elseif ($_GET['success'] === 'deleted'): ?>
                        <div class="alert-success">
                            User berhasil dihapus!
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>

                    <?php
                    $messages = [
                        'empty' => 'Semua kolom wajib diisi.',
                        'email' => 'Format email tidak valid.',
                        'username' => 'Username harus 3-50 karakter dan hanya boleh berisi huruf, angka, atau underscore.',
                        'phone' => 'Nomor HP tidak valid.',
                        'password' => 'Password minimal 8 karakter.',
                        'confirmation' => 'Konfirmasi password tidak cocok.',
                        'duplicate' => 'Username atau email sudah digunakan.',
                        'notfound' => 'Data user tidak ditemukan.',
                        'failed' => 'Proses gagal. Silakan coba lagi.'
                    ];
                    ?>

                    <div class="alert-error">
                        <?= htmlspecialchars(
                            $messages[$_GET['error']] ?? 'Terjadi kesalahan.'
                        ) ?>
                    </div>

                <?php endif; ?>

                <form method="GET" class="search-form">

                    <input type="text" name="search" placeholder="Cari nama, username, atau email..."
                        value="<?= htmlspecialchars($search) ?>">

                    <button type="submit">Cari</button>

                </form>

                <div class="users-table-wrapper">

                    <p class="result-info">
                        Ditemukan <?= count($users) ?> user.
                    </p>

                    <table class="users-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($users) > 0): ?>

                                <?php foreach ($users as $index => $user): ?>

                                    <tr>
                                        <td class="user-number">
                                            <?= $index + 1 ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($user['nama_lengkap']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($user['username']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($user['email']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($user['no_hp']) ?>
                                        </td>


                                        <td>
                                            <div style="display:flex; gap:8px; align-items:center;">

                                                <a href="user_edit.php?id=<?= (int) $user['id'] ?>" class="edit-button">
                                                    Edit
                                                </a>

                                                <form action="../actions/user_delete.php" method="POST"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus user ini?');">
                                                    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

                                                    <button type="submit"
                                                        style="padding:8px 14px; background:#fff0f0; color:#c65353; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty-data">
                                        Data user tidak ditemukan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <footer class="dashboard-footer">
                © <?= date('Y') ?> LumaSpace. Made with care.
            </footer>

        </main>

    </div>

</body>

</html>