<?php
session_start();
// Simulasi data user dari session (hapus simulasi ini jika sudah terhubung database)
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Admin'; // Opsi: Admin, Petugas, Manajer
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Inventori</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            color: #cbd5e1;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            padding: 1.2rem 1.5rem 0.5rem;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.7rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.92rem;
            transition: 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #1e293b;
            color: #ffffff;
            border-left: 4px solid #3b82f6;
        }
        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }
        .topbar {
            background: #ffffff;
            padding: 0.9rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-box-seam-fill text-primary"></i>
        <span>INVENTORI PRO</span>
    </div>

    <div class="mt-2">
        <a href="dashboard.php" class="nav-link active">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <!-- Menu Master Data (Khusus Admin) -->
        <div class="sidebar-heading">Master Data (Admin)</div>
        <a href="barang.php" class="nav-link">
            <i class="bi bi-box"></i> Data Master Barang
        </a>
        <a href="kategori.php" class="nav-link">
            <i class="bi bi-tags"></i> Kategori Barang
        </a>

        <!-- Menu Transaksi (Petugas) -->
        <div class="sidebar-heading">Aktivitas Stok (Petugas)</div>
        <a href="penerimaan.php" class="nav-link">
            <i class="bi bi-box-arrow-in-down text-success"></i> Penerimaan Barang
        </a>
        <a href="pengeluaran.php" class="nav-link">
            <i class="bi bi-box-arrow-up text-danger"></i> Pengeluaran Barang
        </a>
        <a href="penyesuaian.php" class="nav-link">
            <i class="bi bi-sliders text-warning"></i> Penyesuaian Stok
        </a>

        <!-- Menu Laporan (Manajer) -->
        <div class="sidebar-heading">Laporan (Manajer)</div>
        <a href="laporan_stok.php" class="nav-link">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
        </a>
        <a href="riwayat_transaksi.php" class="nav-link">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <header class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Ringkasan Inventori</h5>
            <small class="text-muted">Pantau pergerakan stok masuk, keluar, dan penyesuaian</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold small text-dark"><?= htmlspecialchars($nama_user); ?></div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($role_user); ?></span>
            </div>
            <a href="../controllers/AuthController.php?logout=1" class="btn btn-outline-danger btn-sm" title="Keluar">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </header>

    <!-- Content Body -->
    <div class="container-fluid p-4">
        <!-- Kartu Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold">Total Master Barang</span>
                            <h3 class="fw-bold mb-0 mt-1">128</h3>
                        </div>
                        <div class="icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-boxes"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold">Penerimaan (Bulan Ini)</span>
                            <h3 class="fw-bold mb-0 mt-1 text-success">+450</h3>
                        </div>
                        <div class="icon-box bg-success-subtle text-success">
                            <i class="bi bi-arrow-down-left-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold">Pengeluaran (Bulan Ini)</span>
                            <h3 class="fw-bold mb-0 mt-1 text-danger">-312</h3>
                        </div>
                        <div class="icon-box bg-danger-subtle text-danger">
                            <i class="bi bi-arrow-up-right-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-semibold">Penyesuaian Stok</span>
                            <h3 class="fw-bold mb-0 mt-1 text-warning">5</h3>
                        </div>
                        <div class="icon-box bg-warning-subtle text-warning">
                            <i class="bi bi-wrench-adjustable"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi Terbaru -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">Riwayat Aktivitas Stok Terbaru</h6>
                <div class="d-flex gap-2">
                    <a href="penerimaan.php" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Catat Penerimaan</a>
                    <a href="pengeluaran.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-dash-lg"></i> Catat Pengeluaran</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Aktivitas</th>
                                <th>Jumlah</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Contoh Data Statis (Nanti diganti dengan perulangan query database) -->
                            <tr>
                                <td class="ps-4 fw-semibold">TRX-20261101</td>
                                <td>19 Nov 2026</td>
                                <td>Laptop Lenovo ThinkPad</td>
                                <td>Elektronik</td>
                                <td><span class="badge bg-success-subtle text-success">Penerimaan</span></td>
                                <td class="fw-bold text-success">+15 Unit</td>
                                <td>Andi (Petugas)</td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">TRX-20261102</td>
                                <td>19 Nov 2026</td>
                                <td>Kertas A4 80gsm</td>
                                <td>ATK</td>
                                <td><span class="badge bg-danger-subtle text-danger">Pengeluaran</span></td>
                                <td class="fw-bold text-danger">-20 Rim</td>
                                <td>Andi (Petugas)</td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">TRX-20261103</td>
                                <td>18 Nov 2026</td>
                                <td>Mouse Wireless Logitech</td>
                                <td>Aksesoris</td>
                                <td><span class="badge bg-warning-subtle text-warning-emphasis">Penyesuaian</span></td>
                                <td class="fw-bold text-warning">-1 Unit (Rusak)</td>
                                <td>Admin Gudang</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>