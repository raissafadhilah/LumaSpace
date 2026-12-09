<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

requireUser();

$totalUser = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'user'"
)->fetchColumn();

$stmt = $pdo->query(
    "SELECT id, username, nama_lengkap, email, role, created_at
     FROM users
     ORDER BY created_at DESC"
);

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - LumaSpace</title>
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
                <span>⌂</span> Dashboard
            </a>

            <a href="profile.php" class="nav-link">
                <span>👤</span>
                My Profile
            </a>

            <a href="kontak.php" class="nav-link">
                <span>📇</span>
                My Contacts
            </a>

            <div class="sidebar-bottom">
                <div class="user-mini">
                    <div class="avatar">U</div>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>
                        <small>Member</small>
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
                    <span class="eyebrow">PERSONAL WORKSPACE</span>
                    <h1>My Dashboard</h1>
                    <p>Welcome back, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</p>
                </div>

                <div class="topbar-badge">Member Workspace</div>
            </header>

            <section class="welcome-banner user-banner">
                <div>
                    <span>WELCOME TO LUMASPACE</span>
                    <h2>Your space,<br>your connections.</h2>
                    <p>Explore the community and discover registered members.</p>
                </div>
                <div class="banner-decoration">✿</div>
            </section>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon purple">♙</div>
                    <span>Total Registered Users</span>
                    <h2><?= $totalUser ?></h2>
                    <small>Community members</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <span>Account Status</span>
                    <h2>Active</h2>
                    <small>Your account is available</small>
                </div>

            </section>

            <section class="table-section">

                <div class="section-heading">
                    <div>
                        <h2>Community Members</h2>
                        <p>View registered members in LumaSpace.</p>
                    </div>

                    <span class="record-count">
                        <?= count($users) ?> records
                    </span>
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
                                        No members found.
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