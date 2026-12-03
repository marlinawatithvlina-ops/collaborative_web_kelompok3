<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth_check.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'Kategori tidak valid.';
    header('Location: ../views/kategori.php');
    exit;
}

// Pastikan kategori masih ada.
$stmt = mysqli_prepare($conn, 'SELECT id, nama_kategori FROM kategori WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kategori = mysqli_fetch_assoc($result);

if (!$kategori) {
    $_SESSION['error'] = 'Kategori tidak ditemukan.';
    header('Location: ../views/kategori.php');
    exit;
}

// Jangan hapus kategori yang masih dipakai oleh data barang (mengikuti FK RESTRICT).
$stmt = mysqli_prepare($conn, 'SELECT COUNT(*) AS jumlah FROM barang WHERE kategori_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$used = mysqli_fetch_assoc($result);

if ((int) $used['jumlah'] > 0) {
    $_SESSION['error'] = 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . (int) $used['jumlah'] . ' barang.';
    header('Location: ../views/kategori.php');
    exit;
}

$stmt = mysqli_prepare($conn, 'DELETE FROM kategori WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = 'Kategori "' . $kategori['nama_kategori'] . '" berhasil dihapus.';
} else {
    $_SESSION['error'] = 'Kategori gagal dihapus: ' . mysqli_stmt_error($stmt);
}

header('Location: ../views/kategori.php');
exit;
