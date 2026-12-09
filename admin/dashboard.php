<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

requireAdmin();
$totalUser = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'user'"
)->fetchColumn();

$totalAdmin = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
)->fetchColumn();

$totalProfile = $pdo->query(
    "SELECT COUNT(*) FROM profiles"
)->fetchColumn();

$totalKontak = $pdo->query(
    "SELECT COUNT(*) FROM kontak"
)->fetchColumn();


$stmt = $pdo->query(
    "SELECT id, username, nama_lengkap, email, role, created_at
     FROM users
     ORDER BY created_at DESC
     LIMIT 5"
);

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LumaSpace</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

    <div class="dashboard-container">

        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">L</div>
                <span>LumaSpace</span>
            </div>

            <p class="sidebar-label">MENU UTAMA</p>

            <a href="dashboard.php" class="nav-link active">
                <span>🏠</span>
                Dashboard
            </a>

            <a href="users.php" class="nav-link">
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
                    <span class="eyebrow">ADMINISTRATION</span>
                    <h1>Dashboard Overview</h1>
                    <p>Welcome back, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</p>
                </div>

                <div class="topbar-badge">Admin Workspace</div>
            </header>

            <section class="welcome-banner">
                <div>
                    <span>YOUR MANAGEMENT SPACE</span>
                    <h2>Manage your community<br>with ease.</h2>
                    <p>Monitor your users and keep everything organized in one place.</p>
                </div>
                <div class="banner-decoration">✦</div>
            </section>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon purple">♙</div>
                    <span>Total Users</span>
                    <h2><?= $totalUser ?></h2>
                    <small>Registered user accounts</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">♧</div>
                    <span>Total Admin</span>
                    <h2><?= $totalAdmin ?></h2>
                    <small>Administrator accounts</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">▤</div>
                    <span>Total Profiles</span>
                    <h2><?= $totalProfile ?></h2>
                    <small>Saved user profiles</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon pink">✉</div>
                    <span>Total Contacts</span>
                    <h2><?= $totalKontak ?></h2>
                    <small>Saved contact records</small>
                </div>

            </section>

            <section class="table-section">

                <div class="section-heading">
                    <div>
                        <h2>Recent Users</h2>
                        <p>Latest accounts registered in LumaSpace.</p>
                    </div>
                    <span class="record-count"><?= count($users) ?> records</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>USER</th>
                                <th>USERNAME</th>
                                <th>EMAIL</th>
                                <th>ROLE</th>
                                <th>REGISTERED</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (count($users) > 0): ?>

                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($user['nama_lengkap']) ?>
                                            </strong>
                                        </td>

                                        <td>
                                            @<?= htmlspecialchars($user['username']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($user['email']) ?>
                                        </td>

                                        <td>
                                            <span class="role-badge <?= $user['role'] ?>">
                                                <?= htmlspecialchars(ucfirst($user['role'])) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= date('d M Y', strtotime($user['created_at'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="empty-state">
                                        No users found.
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