<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, email, password FROM login WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    $passwordValid = false;
    if ($user) {
        $storedPassword = $user['password'];
        $passwordValid = password_verify($password, $storedPassword)
            || hash_equals((string) $storedPassword, (string) $password);
    }

    if ($passwordValid) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['email'];
        $_SESSION['role'] = 'Admin';

        header("Location: ../views/dashboard.php");
        exit;
    }

    $_SESSION['error'] = 'Email atau password salah!';
    header("Location: ../views/login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../views/login.php");
    exit;
}

header("Location: ../views/login.php");
exit;