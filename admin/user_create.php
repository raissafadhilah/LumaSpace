<?php
require_once '../includes/auth_check.php';
require_once "../includes/csrf.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User | LumaSpace</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .create-content {
            padding: 32px;
            max-width: 900px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            margin-bottom: 6px;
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
            .create-content {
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

    <div class="create-content">

        <div class="page-heading">
            <h1>Tambah User</h1>
            <p>Tambahkan akun pengguna baru ke dalam LumaSpace.</p>
        </div>

        <div class="form-card">

            <form action="../actions/user_create.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap"
                            maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Contoh: raissa123" minlength="3"
                            maxlength="50" required>
                        <span class="form-note">
                            Gunakan huruf, angka, atau underscore.
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="nama@email.com" maxlength="100"
                            required>
                    </div>

                    <div class="form-group full">
                        <label for="no_hp">Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" maxlength="20"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                            minlength="8" required>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi_password">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password"
                            placeholder="Ulangi password" minlength="8" required>
                    </div>

                </div>

                <div class="form-actions">

                    <a href="users.php" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-submit">
                        Simpan User
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>