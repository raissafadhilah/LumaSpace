
<?php

require_once '../includes/auth_check.php';
require_once '../config/database.php';

requireUser();

$stmt = $pdo->prepare(
    "SELECT foto, tanggal_lahir, jenis_kelamin, alamat, bio
     FROM profiles
     WHERE user_id = :user_id"
);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$profile = $stmt->fetch();

if (!$profile) {
    header('Location: dashboard.php');
    exit;
}

$foto = $profile['foto'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .profile-heading {
            margin-bottom: 28px;
        }

        .profile-heading h2 {
            margin-bottom: 6px;
        }

        .profile-heading p {
            color: #85859a;
            margin: 0;
        }

        .profile-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 5px 24px rgba(50, 40, 90, 0.05);
            max-width: 850px;
        }

        .profile-photo-section {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #f0eef5;
        }

        .profile-photo {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            object-fit: cover;
            background: #eeeafa;
            border: 4px solid #f4f1fc;
        }

        .profile-photo-placeholder {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eeeafa;
            color: #8170c9;
            font-size: 38px;
            font-weight: 700;
        }

        .photo-info h3 {
            margin: 0 0 7px;
        }

        .photo-info p {
            margin: 0;
            color: #85859a;
            font-size: 13px;
        }

        .profile-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .profile-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .profile-form-group.full-width {
            grid-column: 1 / -1;
        }

        .profile-form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #45445a;
        }

        .profile-form-group input,
        .profile-form-group select,
        .profile-form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e2ef;
            border-radius: 10px;
            outline: none;
            font: inherit;
            color: #45445a;
            background: white;
            box-sizing: border-box;
        }

        .profile-form-group input:focus,
        .profile-form-group select:focus,
        .profile-form-group textarea:focus {
            border-color: #9b8bd8;
        }

        .profile-form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .profile-form-group input[type="file"] {
            padding: 10px;
            font-size: 13px;
        }

        .profile-submit {
            margin-top: 25px;
            padding: 13px 22px;
            border: none;
            border-radius: 11px;
            background: #8170c9;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .profile-submit:hover {
            background: #6d5bb5;
            transform: translateY(-2px);
        }

        .alert-success,
        .alert-error {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            max-width: 850px;
        }

        .alert-success {
            background: #e8f8ef;
            color: #27794a;
        }

        .alert-error {
            background: #fff0f0;
            color: #b74747;
        }

        @media (max-width: 650px) {
            .profile-form-grid {
                grid-template-columns: 1fr;
            }

            .profile-photo-section {
                align-items: flex-start;
                flex-direction: column;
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

            <a href="profile.php" class="nav-link active">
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
                    <span class="eyebrow">PERSONAL INFORMATION</span>
                    <h1>My Profile</h1>
                    <p>Kelola informasi pribadi akun LumaSpace kamu.</p>
                </div>

                <div class="topbar-badge">User Workspace</div>
            </header>

            <section>

                <div class="profile-heading">
                    <h2>Profile Information</h2>
                    <p>Lengkapi informasi profil agar data akun kamu lebih lengkap.</p>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert-success">
                        Profil berhasil diperbarui!
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <?php
                    $messages = [
                        'invalid' => 'Data yang dikirim tidak valid.',
                        'photo' => 'Foto harus berformat JPG, JPEG, atau PNG.',
                        'size' => 'Ukuran foto maksimal 2 MB.',
                        'upload' => 'Foto gagal diunggah.',
                        'failed' => 'Profil gagal diperbarui. Silakan coba lagi.'
                    ];
                    ?>

                    <div class="alert-error">
                        <?= htmlspecialchars(
                            $messages[$_GET['error']] ?? 'Terjadi kesalahan.'
                        ) ?>
                    </div>
                <?php endif; ?>

                <div class="profile-card">

                    <form
                        action="../actions/profile_update.php"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        <div class="profile-photo-section">

                            <?php if ($foto !== ''): ?>
                                <img
                                    src="../assets/uploads/profiles/<?= rawurlencode($foto) ?>"
                                    alt="Foto Profil"
                                    class="profile-photo"
                                >
                            <?php else: ?>
                                <div class="profile-photo-placeholder">
                                    <?= strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>

                            <div class="photo-info">
                                <h3>Foto Profil</h3>
                                <p>Format JPG, JPEG, atau PNG. Maksimal 2 MB.</p>

                                <div style="margin-top:12px;">
                                    <input
                                        type="file"
                                        name="foto"
                                        accept=".jpg,.jpeg,.png"
                                    >
                                </div>
                            </div>

                        </div>

                        <div class="profile-form-grid">

                            <div class="profile-form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>

                                <input
                                    type="date"
                                    id="tanggal_lahir"
                                    name="tanggal_lahir"
                                    value="<?= htmlspecialchars($profile['tanggal_lahir'] ?? '') ?>"
                                >
                            </div>

                            <div class="profile-form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>

                                <select id="jenis_kelamin" name="jenis_kelamin">
                                    <option value="">Pilih jenis kelamin</option>

                                    <option
                                        value="Laki-laki"
                                        <?= ($profile['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>
                                    >
                                        Laki-laki
                                    </option>

                                    <option
                                        value="Perempuan"
                                        <?= ($profile['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>
                                    >
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="profile-form-group full-width">
                                <label for="alamat">Alamat</label>

                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    placeholder="Masukkan alamat tempat tinggal..."
                                ><?= htmlspecialchars($profile['alamat'] ?? '') ?></textarea>
                            </div>

                            <div class="profile-form-group full-width">
                                <label for="bio">Bio</label>

                                <textarea
                                    id="bio"
                                    name="bio"
                                    placeholder="Ceritakan sedikit tentang diri kamu..."
                                ><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                            </div>

                        </div>

                        <button type="submit" class="profile-submit">
                            Simpan Perubahan
                        </button>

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
