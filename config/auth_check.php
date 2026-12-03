<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

function cekRole($allowed_roles = []) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        die("Akses ditolak: Anda tidak memiliki izin untuk halaman ini.");
    }
}