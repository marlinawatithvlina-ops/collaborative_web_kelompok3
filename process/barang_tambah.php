<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/barang.php');
    exit;
}

$kode_barang  = trim($_POST['kode_barang'] ?? '');
$nama_barang  = trim($_POST['nama_barang'] ?? '');
$kategori_val = trim($_POST['kategori'] ?? '');
$satuan       = trim($_POST['satuan'] ?? '');
$stok         = (int) ($_POST['stok'] ?? 0);
$stok_minimum = (int) ($_POST['stok_minimum'] ?? 5);

// Validasi input dasar
if ($kode_barang === '' || $nama_barang === '' || $kategori_val === '' || $satuan === '') {
    $_SESSION['error'] = 'Semua field wajib barang harus diisi.';
    header('Location: ../views/barang.php');
    exit;
}

if ($stok < 0 || $stok_minimum < 1) {
    $_SESSION['error'] = 'Stok awal tidak boleh negatif dan stok minimum minimal 1.';
    header('Location: ../views/barang.php');
    exit;
}

// Cari kategori berdasarkan ID atau nama.
if (ctype_digit($kategori_val)) {
    $stmt_kategori = mysqli_prepare($conn, 'SELECT id FROM kategori WHERE id = ? LIMIT 1');
    $kategori_id = (int) $kategori_val;
    mysqli_stmt_bind_param($stmt_kategori, 'i', $kategori_id);
} else {
    $stmt_kategori = mysqli_prepare($conn, 'SELECT id FROM kategori WHERE nama_kategori = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt_kategori, 's', $kategori_val);
}

mysqli_stmt_execute($stmt_kategori);
$result_kategori = mysqli_stmt_get_result($stmt_kategori);
$kategori = mysqli_fetch_assoc($result_kategori);
mysqli_stmt_close($stmt_kategori);

if (!$kategori) {
    $_SESSION['error'] = 'Kategori barang tidak ditemukan di database.';
    header('Location: ../views/barang.php');
    exit;
}

// Cek duplikasi kode barang.
$stmt_cek = mysqli_prepare($conn, 'SELECT id FROM barang WHERE kode_barang = ? LIMIT 1');
mysqli_stmt_bind_param($stmt_cek, 's', $kode_barang);
mysqli_stmt_execute($stmt_cek);
$result_cek = mysqli_stmt_get_result($stmt_cek);

if (mysqli_fetch_assoc($result_cek)) {
    mysqli_stmt_close($stmt_cek);
    $_SESSION['error'] = "Kode barang '$kode_barang' sudah terdaftar.";
    header('Location: ../views/barang.php');
    exit;
}
mysqli_stmt_close($stmt_cek);

// Pastikan kolom stok_minimum tersedia pada skema lama.
$check_column = mysqli_query($conn, "SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'barang' AND COLUMN_NAME = 'stok_minimum'");
if (!$check_column || mysqli_num_rows($check_column) === 0) {
    mysqli_query($conn, 'ALTER TABLE barang ADD COLUMN stok_minimum INT NOT NULL DEFAULT 0 AFTER stok_saat_ini');
}

$stmt_insert = mysqli_prepare(
    $conn,
    'INSERT INTO barang (kategori_id, kode_barang, nama_barang, satuan, stok_saat_ini, stok_minimum) VALUES (?, ?, ?, ?, ?, ?)'
);
mysqli_stmt_bind_param(
    $stmt_insert,
    'isssii',
    $kategori['id'],
    $kode_barang,
    $nama_barang,
    $satuan,
    $stok,
    $stok_minimum
);

if (mysqli_stmt_execute($stmt_insert)) {
    $_SESSION['success'] = "Barang '$nama_barang' ($kode_barang) berhasil ditambahkan ke master barang.";
} else {
    $_SESSION['error'] = 'Gagal menyimpan data barang: ' . mysqli_stmt_error($stmt_insert);
}

mysqli_stmt_close($stmt_insert);
header('Location: ../views/barang.php');
exit;