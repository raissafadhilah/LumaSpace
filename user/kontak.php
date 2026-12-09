<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

$stmt = $pdo->prepare(
    "SELECT id, nama_kontak, email_kontak, telepon_kontak, created_at
     FROM kontak
     WHERE user_id = :user_id
     ORDER BY created_at DESC"
);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$kontak = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Contacts - LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .contact-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .contact-heading h2 {
            margin-bottom: 6px;
        }

        .contact-heading p {
            color: #85859a;
            margin: 0;
        }

        .contact-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 24px rgba(50, 40, 90, 0.05);
            overflow-x: auto;
        }

        .contact-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .contact-table th,
        .contact-table td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #f0eef5;
            font-size: 14px;
        }

        .contact-table th {
            color: #85859a;
            font-weight: 600;
        }

        .contact-table td {
            color: #45445a;
        }

        .contact-number {
            color: #9b8bd8;
            font-weight: 700;
        }

        .empty-data {
            text-align: center !important;
            padding: 35px !important;
            color: #999 !important;
        }

        .add-contact-button {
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

        .add-contact-button:hover {
            background: #6d5bb5;
            transform: translateY(-2px);
        }

        .contact-info {
            color: #85859a;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .alert-success {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #e8f8ef;
            color: #27794a;
            font-size: 14px;
        }

        .alert-error {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #fff0f0;
            color: #b74747;
            font-size: 14px;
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
                    <h1>My Contacts</h1>
                    <p>Kelola daftar kontak pribadi kamu.</p>
                </div>

                <div class="topbar-badge">User Workspace</div>
            </header>

            <section>

                <div class="contact-heading">
                    <div>
                        <h2>Contact List</h2>
                        <p>Daftar kontak yang sudah kamu simpan.</p>
                    </div>

                    <a href="kontak_create.php" class="add-contact-button">
                        + Tambah Kontak
                    </a>
                </div>

                <?php if (isset($_GET['success'])): ?>

                    <?php if ($_GET['success'] === 'created'): ?>
                        <div class="alert-success">
                            Kontak berhasil ditambahkan!
                        </div>
                    <?php elseif ($_GET['success'] === 'updated'): ?>
                        <div class="alert-success">
                            Kontak berhasil diperbarui!
                        </div>
                    <?php elseif ($_GET['success'] === 'deleted'): ?>
                        <div class="alert-success">
                            Kontak berhasil dihapus!
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>

                    <?php

                    $messages = [
                        'empty' => 'Nama kontak wajib diisi.',
                        'email' => 'Format email tidak valid.',
                        'phone' => 'Nomor telepon tidak valid.',
                        'invalid' => 'Panjang data melebihi batas yang diperbolehkan.',
                        'notfound' => 'Data kontak tidak ditemukan.',
                        'failed' => 'Terjadi kesalahan. Silakan coba lagi.'
                    ];
                    ?>

                    <div class="alert-error">
                        <?= htmlspecialchars(
                            $messages[$_GET['error']] ?? 'Terjadi kesalahan.'
                        ) ?>
                    </div>

                <?php endif; ?>

                <div class="contact-card">

                    <p class="contact-info">
                        Total kontak: <?= count($kontak) ?> data
                    </p>

                    <table class="contact-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kontak</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Tanggal Ditambahkan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($kontak) > 0): ?>

                                <?php foreach ($kontak as $index => $item): ?>

                                    <tr>
                                        <td class="contact-number">
                                            <?= $index + 1 ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($item['nama_kontak']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($item['email_kontak'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($item['telepon_kontak'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= date(
                                                'd M Y',
                                                strtotime($item['created_at'])
                                            ) ?>
                                        </td>


                                        <td>
                                            <div style="display:flex;gap:8px;align-items:center;">

                                                <a href="kontak_edit.php?id=<?= (int) $item['id'] ?>"
                                                    style="display:inline-block;padding:8px 14px;background:#eeeafa;color:#7462b7;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;">
                                                    Edit
                                                </a>

                                                <form action="../actions/kontak_delete.php" method="POST"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus kontak ini?');">
                                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">

                                                    <button type="submit"
                                                        style="padding:8px 14px;background:#fff0f0;color:#c65353;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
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
                                        Belum ada kontak yang ditambahkan.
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