<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input
if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
    $_SESSION['register_error'] = 'Semua field harus diisi.';
    header("Location: ../register.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['register_error'] = 'Password minimal 6 karakter.';
    header("Location: ../register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['register_error'] = 'Format email tidak valid.';
    header("Location: ../register.php");
    exit;
}

// Cek apakah username atau email sudah ada
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['register_error'] = 'Username atau email sudah terdaftar.';
    $stmt->close();
    $conn->close();
    header("Location: ../register.php");
    exit;
}
$stmt->close();

// Hash password dan simpan
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'user')");
$stmt->bind_param("ssss", $username, $email, $hashed, $full_name);

if ($stmt->execute()) {
    $_SESSION['register_success'] = 'Akun berhasil dibuat! Silakan login.';
    $stmt->close();
    $conn->close();
    header("Location: ../login.php");
    exit;
} else {
    $_SESSION['register_error'] = 'Gagal membuat akun. Coba lagi.';
    $stmt->close();
    $conn->close();
    header("Location: ../register.php");
    exit;
}
?>
