<?php
require_once __DIR__ . '/../config/auth_check.php';
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventori</title>
</head>
<body>
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?> (Role: <?= strtoupper($role); ?>)</h2>
    <ul>
        <?php if ($role === 'admin'): ?>
            <li><a href="kategori.php">Kelola Master Kategori</a></li>
            <li><a href="barang.php">Kelola Master Barang</a></li>
        <?php endif; ?>

        <?php if ($role === 'petugas'): ?>
            <li><a href="transaksi.php">Catat Transaksi Stok (Masuk / Keluar / Penyesuaian)</a></li>
        <?php endif; ?>

        <?php if ($role === 'manajer'): ?>
            <li><a href="laporan.php">Laporan Stok & Riwayat Transaksi</a></li>
        <?php endif; ?>

        <li><a href="../controllers/AuthController.php?logout=1">Logout</a></li>
    </ul>
</body>
</html>