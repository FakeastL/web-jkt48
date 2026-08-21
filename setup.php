<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'jkt48_fanpage';

// Koneksi ke MySQL
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum ada
$conn->query("CREATE DATABASE IF NOT EXISTS `$database`");
$conn->select_db($database);

// Buat tabel users
$conn->query("CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'user') DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `last_login` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Buat user default admin jika belum ada
$check = $conn->query("SELECT id FROM users WHERE username = 'admin'");
if ($check->num_rows === 0) {
    $hashed = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, email, password, full_name, role) 
                  VALUES ('admin', 'admin@jkt48fan.com', '$hashed', 'Administrator', 'admin')");
}

// Buat user biasa jika belum ada
$check2 = $conn->query("SELECT id FROM users WHERE username = 'user'");
if ($check2->num_rows === 0) {
    $hashed2 = password_hash('user123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, email, password, full_name, role) 
                  VALUES ('user', 'user@jkt48fan.com', '$hashed2', 'JKT48 Fan', 'user')");
}

$conn->close();

echo "<h2>Setup berhasil!</h2>";
echo "<p>Database <strong>jkt48_fanpage</strong> dan tabel <strong>users</strong> telah dibuat.</p>";
echo "<h3>Akun default:</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> username: admin | password: admin123</li>";
echo "<li><strong>User:</strong> username: user | password: user123</li>";
echo "</ul>";
echo "<p><a href='login.php'>Ke halaman Login</a></p>";
?>
