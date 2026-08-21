<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';

// Ambil data user terkini
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Ambil statistik untuk admin
$total_users = 0;
$recent_users = [];
if ($_SESSION['role'] === 'admin') {
    $result = $conn->query("SELECT COUNT(*) as total FROM users");
    $total_users = $result->fetch_assoc()['total'];

    $result2 = $conn->query("SELECT id, username, full_name, email, role, created_at, last_login FROM users ORDER BY created_at DESC LIMIT 10");
    while ($row = $result2->fetch_assoc()) {
        $recent_users[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <title>Dashboard - JKT48 Fan Page</title>
    <link rel="icon" type="image/png" href=".img/Jkt48.png">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src=".img/Jkt48.png" alt="JKT48" class="sidebar-logo">
            <span class="sidebar-title">JKT48</span>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-link active">
                <span class="sidebar-icon">&#9776;</span>
                Dashboard
            </a>
            <a href="index.php" class="sidebar-link">
                <span class="sidebar-icon">&#9750;</span>
                Fan Page
            </a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="#users" class="sidebar-link" onclick="scrollToUsers()">
                <span class="sidebar-icon">&#9823;</span>
                Users
            </a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="auth/logout.php" class="logout-btn">
                <span>&#10140;</span> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <button class="menu-toggle" id="menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="topbar-right">
                <span class="user-role <?= $_SESSION['role'] ?>"><?= ucfirst($_SESSION['role']) ?></span>
                <span class="user-greeting">Halo, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></span>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <h1 class="page-title">Dashboard</h1>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #e63222, #ff6b6b);">&#9823;</div>
                    <div class="stat-info">
                        <h3><?= $_SESSION['role'] === 'admin' ? $total_users : '1' ?></h3>
                        <p><?= $_SESSION['role'] === 'admin' ? 'Total Users' : 'Akun Anda' ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #0f3460, #16213e);">&#9788;</div>
                    <div class="stat-info">
                        <h3>6</h3>
                        <p>Member Ditampilkan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #2ecc71, #27ae60);">&#9654;</div>
                    <div class="stat-info">
                        <h3>1</h3>
                        <p>Video</p>
                    </div>
                </div>
            </div>

            <!-- User Profile Card -->
            <div class="profile-section">
                <h2 class="section-title">Profil Anda</h2>
                <div class="profile-card">
                    <div class="profile-avatar"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
                    <div class="profile-details">
                        <div class="profile-row">
                            <span class="label">Nama Lengkap</span>
                            <span class="value"><?= htmlspecialchars($user['full_name']) ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Username</span>
                            <span class="value"><?= htmlspecialchars($user['username']) ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Email</span>
                            <span class="value"><?= htmlspecialchars($user['email']) ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Role</span>
                            <span class="value badge-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Terdaftar</span>
                            <span class="value"><?= date('d M Y, H:i', strtotime($user['created_at'])) ?></span>
                        </div>
                        <div class="profile-row">
                            <span class="label">Login Terakhir</span>
                            <span class="value"><?= $user['last_login'] ? date('d M Y, H:i', strtotime($user['last_login'])) : 'Pertama kali' ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin: User List -->
            <?php if ($_SESSION['role'] === 'admin' && !empty($recent_users)): ?>
            <div class="users-section" id="users">
                <h2 class="section-title">Daftar User</h2>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Login Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_users as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td><?= htmlspecialchars($u['full_name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td><?= $u['last_login'] ? date('d M Y, H:i', strtotime($u['last_login'])) : '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Sidebar toggle untuk mobile
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Tutup sidebar saat klik di luar
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });

        function scrollToUsers() {
            document.getElementById('users').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>
