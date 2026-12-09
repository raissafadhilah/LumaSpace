
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);

if ($isLoggedIn) {
    $mainLink = 'dashboard.php';
    $mainText = 'Buka Dashboard';
} else {
    $mainLink = 'auth/register.php';
    $mainText = 'Mulai Sekarang';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LumaSpace - Your Space, Your Connection</title>

    <meta name="description" content="LumaSpace adalah platform pengelolaan pengguna, profil, dan kontak dengan pengalaman yang sederhana dan nyaman.">

    <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand">
            <span class="brand-icon">L</span>
            <span>LumaSpace</span>
        </a>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#features">Features</a>
        </div>

        <div class="nav-actions">
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="nav-login">Dashboard</a>
            <?php else: ?>
                <a href="auth/login.php" class="nav-login">Login</a>
                <a href="auth/register.php" class="nav-register">Get Started ↗</a>
            <?php endif; ?>
        </div>
    </nav>


    <main>

        <section class="hero" id="home">

            <div class="hero-content">

                <div class="hero-label">
                    <span class="status-dot"></span>
                    YOUR PERSONAL MANAGEMENT SPACE
                </div>

                <h1>
                    Everything you need,
                    <span>in one space.</span>
                </h1>

                <p class="hero-description">
                    Kenali ruang digital yang lebih terorganisir.
                    Kelola pengguna, informasi profil, dan kontak
                    dengan pengalaman yang sederhana dan nyaman.
                </p>

                <div class="hero-actions">
                    <a href="<?= htmlspecialchars($mainLink) ?>" class="primary-button">
                        <?= htmlspecialchars($mainText) ?>
                        <span>↗</span>
                    </a>

                    <a href="#about" class="secondary-button">
                        Explore LumaSpace
                    </a>
                </div>

                <div class="hero-note">
                    <span>✦</span>
                    Simple experience. Better organization.
                </div>

            </div>

            <div class="hero-visual">

                <div class="visual-orbit orbit-one"></div>
                <div class="visual-orbit orbit-two"></div>

                <div class="floating-shape shape-one"></div>
                <div class="floating-shape shape-two"></div>

                <div class="preview-card">

                    <div class="preview-top">
                        <div>
                            <span class="preview-caption">YOUR SPACE</span>
                            <h3>Welcome to LumaSpace</h3>
                        </div>

                        <div class="preview-symbol">✦</div>
                    </div>

                    <div class="preview-profile">
                        <div class="preview-avatar">L</div>

                        <div>
                            <strong>Your Profile</strong>
                            <span>Everything in one place</span>
                        </div>

                        <span class="profile-check">✓</span>
                    </div>

                    <div class="preview-divider"></div>

                    <div class="preview-items">

                        <div class="preview-item">
                            <div class="preview-item-icon purple-bg">♙</div>
                            <div>
                                <strong>User Management</strong>
                                <span>Organized user data</span>
                            </div>
                        </div>

                        <div class="preview-item">
                            <div class="preview-item-icon green-bg">◇</div>
                            <div>
                                <strong>Personal Profile</strong>
                                <span>Your personal information</span>
                            </div>
                        </div>

                        <div class="preview-item">
                            <div class="preview-item-icon orange-bg">♡</div>
                            <div>
                                <strong>Contact Collection</strong>
                                <span>Keep connections close</span>
                            </div>
                        </div>

                    </div>

                    <div class="preview-bottom">
                        <span>✦ LumaSpace Experience</span>
                        <span>01 / 03</span>
                    </div>

                </div>

                <div class="floating-note note-top">
                    <span class="note-icon">✦</span>
                    <div>
                        <strong>Stay Organized</strong>
                        <small>Everything in its place</small>
                    </div>
                </div>

                <div class="floating-note note-bottom">
                    <span class="note-icon green-note">✓</span>
                    <div>
                        <strong>Your space, your way</strong>
                        <small>Simple and comfortable</small>
                    </div>
                </div>

            </div>

            <div class="hero-bottom">
                <span>SCROLL TO EXPLORE</span>
                <span class="scroll-line"></span>
            </div>

        </section>

        <section class="about-section" id="about">

            <div class="section-label">01 — ABOUT LUMASPACE</div>

            <div class="about-content">

                <div class="about-heading">
                    <h2>
                        A little more organized.
                        <span>A lot more connected.</span>
                    </h2>
                </div>

                <div class="about-description">
                    <p>
                        LumaSpace dirancang sebagai ruang digital untuk
                        membantu pengelolaan informasi pengguna secara
                        lebih terstruktur.
                    </p>

                    <p>
                        Mulai dari data akun, informasi pribadi, hingga
                        daftar kontak. Semuanya dapat dikelola dalam
                        satu platform yang mudah digunakan.
                    </p>

                    <a href="#features" class="text-link">
                        Discover our features <span>↗</span>
                    </a>
                </div>

            </div>

            <div class="about-decoration">L.</div>

        </section>

        <section class="features-section" id="features">

            <div class="section-label">02 — WHAT YOU CAN DO</div>

            <div class="features-heading">
                <div>
                    <h2>Designed for your<br><span>everyday needs.</span></h2>
                </div>

                <p>
                    Semua kebutuhan pengelolaan informasi
                    dalam satu pengalaman yang praktis.
                </p>
            </div>

            <div class="features-grid">

                <article class="feature-card feature-purple">

                    <div class="feature-number">01</div>

                    <div class="feature-icon">♙</div>

                    <h3>User Management</h3>

                    <p>
                        Pengelolaan data pengguna dengan fitur
                        tambah, lihat, ubah, dan hapus yang
                        terstruktur sesuai hak akses.
                    </p>

                    <span class="feature-arrow">↗</span>

                </article>


                <article class="feature-card feature-green">

                    <div class="feature-number">02</div>

                    <div class="feature-icon">◇</div>

                    <h3>Personal Profile</h3>

                    <p>
                        Simpan dan perbarui informasi pribadi,
                        foto profil, serta detail lainnya
                        dalam satu tempat.
                    </p>

                    <span class="feature-arrow">↗</span>

                </article>


                <article class="feature-card feature-orange">

                    <div class="feature-number">03</div>

                    <div class="feature-icon">♡</div>

                    <h3>Contact Management</h3>

                    <p>
                        Kelola daftar kontak pribadi agar
                        informasi koneksi penting lebih
                        mudah ditemukan dan diperbarui.
                    </p>

                    <span class="feature-arrow">↗</span>

                </article>

            </div>

        </section>

        <section class="cta-section">

            <div class="cta-decoration"></div>

            <div class="cta-content">

                <span class="cta-label">YOUR SPACE STARTS HERE</span>

                <h2>
                    Make room for
                    <span>better organization.</span>
                </h2>

                <p>
                    Mulai pengalaman pengelolaan informasi
                    yang lebih sederhana bersama LumaSpace.
                </p>

                <a href="<?= htmlspecialchars($mainLink) ?>" class="cta-button">
                    <?= htmlspecialchars($mainText) ?>
                    <span>↗</span>
                </a>

            </div>

            <div class="cta-star star-one">✦</div>
            <div class="cta-star star-two">✧</div>

        </section>

    </main>

    <footer class="footer">

        <a href="index.php" class="brand footer-brand">
            <span class="brand-icon">L</span>
            <span>LumaSpace</span>
        </a>

        <p>Your space, your connection.</p>

        <span class="copyright">
            © <?= date('Y') ?> LumaSpace. All rights reserved.
        </span>

    </footer>

</body>
</html>
