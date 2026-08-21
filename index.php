<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? ($_SESSION['username'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <title>JKT48</title>
        <link rel="icon" type="image/png" href=".img/Jkt48.png">
    </head>
    <body>
        <nav>
            <div class="nav-brand">
                <img src=".img/Jkt48.png" alt="JKT48" class="nav-logo">
                <span class="nav-title">JKT48</span>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#members">Member</a></li>
                <li><a href="#about">About</a></li>
                <li>
                    <button id="dark-mode-toggle" class="dark-mode-btn" title="Toggle Dark Mode">
                        <span class="icon-sun">&#9788;</span>
                        <span class="icon-moon" style="display:none;">&#9790;</span>
                    </button>
                </li>
                <?php if ($is_logged_in): ?>
                <li>
                    <span class="user-greeting-nav">Halo, <strong><?= htmlspecialchars($username) ?></strong></span>
                </li>
                <li>
                    <a href="dashboard.php" class="btn-dashboard">Dashboard</a>
                </li>
                <li>
                    <a href="auth/logout.php" class="btn-logout">Logout</a>
                </li>
                <?php else: ?>
                <li>
                    <a href="login.php" class="btn-signin">Sign In</a>
                </li>
                <?php endif; ?>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="hero">
            <h1>Welcome to JKT48 Fan Page</h1>
            <p>Idol group berbasis di Jakarta, Indonesia</p>
        </section>

        <!-- Member Gallery -->
        <section id="members" class="members-section">
            <h2 class="section-title">Member JKT48</h2>
            
            <!-- Search & Filter Controls -->
            <div class="filter-container">
                <div class="search-box">
                    <svg class="search-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="search-member" placeholder="Cari nama member..." aria-label="Cari member">
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">Semua</button>
                    <button class="filter-btn" data-filter="Generation 3">Gen 3</button>
                    <button class="filter-btn" data-filter="Generation 7">Gen 7</button>
                    <button class="filter-btn" data-filter="Generation 9">Gen 9</button>
                    <button class="filter-btn" data-filter="Generation 12">Gen 12</button>
                </div>
            </div>

            <p id="no-members" class="no-members-msg" style="display: none;">Member tidak ditemukan.</p>

            <div class="member-grid">
                <div class="member-card" data-name="Fritzy Rosemerian" data-gen="Generation 12">
                    <div class="member-img-placeholder">
                        <img src=".img/Fritzy JKT48.jpg" alt="Fritzy Rosemerian" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Fritzy Rosemerian</h3>
                        <p class="member-gen">Generation 12</p>
                        <p class="member-desc">Salah satu member populer JKT48</p>
                    </div>
                </div>
                <div class="member-card" data-name="Zee Asadel" data-gen="Generation 7">
                    <div class="member-img-placeholder">
                        <img src=".img/Zee jkt48.jpg" alt="Zee Asadel" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Zee Asadel</h3>
                        <p class="member-gen">Generation 7</p>
                        <p class="member-desc">Member dengan kepribadian ceria</p>
                    </div>
                </div>
                <div class="member-card" data-name="Angelina Christy" data-gen="Generation 7">
                    <div class="member-img-placeholder">
                        <img src=".img/christy jkt49.jpg" alt="Angelina Christy" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Angelina Christy</h3>
                        <p class="member-gen">Generation 7</p>
                        <p class="member-desc">Dikenal dengan suara merdu</p>
                    </div>
                </div>
                <div class="member-card" data-name="Freya Jayawardana" data-gen="Generation 7">
                    <div class="member-img-placeholder">
                        <img src=".img/freya jkt48.jpg" alt="Freya Jayawardana" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Freya Jayawardana</h3>
                        <p class="member-gen">Generation 7</p>
                        <p class="member-desc">Center di banyak single</p>
                    </div>
                </div>
                <div class="member-card" data-name="Marsha Lenathea" data-gen="Generation 9">
                    <div class="member-img-placeholder">
                        <img src=".img/Marsha jkt48.jpg" alt="Marsha Lenathea" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Marsha Lenathea</h3>
                        <p class="member-gen">Generation 9</p>
                        <p class="member-desc">Performer yang energik</p>
                    </div>
                </div>
                <div class="member-card" data-name="Shania Gracia" data-gen="Generation 3">
                    <div class="member-img-placeholder">
                        <img src=".img/gracia jkt48.jpg" alt="Shania Gracia" class="member-img">
                    </div>
                    <div class="member-info">
                        <h3>Shania Gracia</h3>
                        <p class="member-gen">Generation 3</p>
                        <p class="member-desc">Member multitalenta</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Video Section -->
        <section id="about" class="video-section">
            <h2 class="section-title">Video</h2>
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/v3F_psiQETE?si=LZLXwbcvc_RUz5Jt" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </section>

        <footer>
            <div class="footer-content">
                <div class="footer-brand">
                    <img src=".img/Jkt48.png" alt="JKT48" class="footer-logo">
                    <span>JKT48 Fan Page</span>
                </div>
                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#members">Member</a>
                    <a href="#about">About</a>
                    <a href="https://youtu.be/v3F_psiQETE?si=g-pxDSvOq76kU_Sk" target="_blank">YouTube</a>
                </div>
                <p class="footer-copy">&copy; 2026 JKT48 Fan Page. All rights reserved.</p>
            </div>
        </footer>

        <!-- Scroll to Top Button -->
        <button id="scroll-top" class="scroll-top-btn" title="Kembali ke atas">&#8679;</button>

        <script src="js/script.js"></script>
    </body>
</html>
