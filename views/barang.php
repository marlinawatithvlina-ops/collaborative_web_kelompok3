<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Admin';

// Data simulasi master barang (nanti diganti dengan query SELECT dari database)
$daftar_barang = [
    [
        'id' => 1,
        'kode_barang' => 'BRG-001',
        'nama_barang' => 'Laptop Lenovo ThinkPad X1',
        'kategori' => 'Elektronik',
        'satuan' => 'Unit',
        'stok' => 15,
        'stok_minimum' => 5
    ],
    [
        'id' => 3,
        'kode_barang' => 'BRG-002',
        'nama_barang' => 'Mouse Wireless Logitech M331',
        'kategori' => 'Aksesoris',
        'satuan' => 'Unit',
        'stok' => 4,
        'stok_minimum' => 10
    ],
    
];

$daftar_kategori = ['Elektronik', 'Aksesoris', ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Barang - Sistem Inventori</title>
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
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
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
        <a href="dashboard.php" class="nav-link">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="sidebar-heading">Master Data (Admin)</div>
        <a href="barang.php" class="nav-link active">
            <i class="bi bi-box"></i> Data Master Barang
        </a>
        <a href="kategori.php" class="nav-link">
            <i class="bi bi-tags"></i> Kategori Barang
        </a>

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

        <div class="sidebar-heading">Laporan & Dokumentasi</div>
        <a href="laporan_stok.php" class="nav-link">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
        </a>
        <a href="riwayat_transaksi.php" class="nav-link">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>
        <a href="berita_acara.php" class="nav-link">
            <i class="bi bi-file-earmark-text"></i> Berita Acara Sistem
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <header class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
            <small class="text-muted">Kelola daftar barang, kategori, satuan, dan batas stok minimum</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold small text-dark"><?= htmlspecialchars($nama_user); ?></div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($role_user); ?></span>
            </div>
            <a href="login.php" class="btn btn-outline-danger btn-sm" title="Keluar">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </header>

    <!-- Content Body -->
    <div class="container-fluid p-4">

        <!-- Notifikasi Alert (jika ada pesan dari proses CRUD) -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <!-- Card Tabel Master Barang -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark">Daftar Master Barang</h6>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang Baru
                </button>
            </div>

            <div class="card-body">
                <!-- Filter & Pencarian -->
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari kode atau nama barang...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="filterKategori" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelBarang">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 5%;">No</th>
                                <th style="width: 13%;">Kode Barang</th>
                                <th style="width: 27%;">Nama Barang</th>
                                <th style="width: 15%;">Kategori</th>
                                <th style="width: 10%;">Satuan</th>
                                <th style="width: 10%;" class="text-center">Stok</th>
                                <th style="width: 10%;" class="text-center">Status</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($daftar_barang as $item): ?>
                                <?php $is_low = $item['stok'] <= $item['stok_minimum']; ?>
                                <tr>
                                    <td class="ps-3"><?= $no++; ?></td>
                                    <td class="fw-semibold text-primary"><?= htmlspecialchars($item['kode_barang']); ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($item['nama_barang']); ?></td>
                                    <td><span class="badge bg-secondary-subtle text-secondary"><?= htmlspecialchars($item['kategori']); ?></span></td>
                                    <td><?= htmlspecialchars($item['satuan']); ?></td>
                                    <td class="text-center fw-bold"><?= $item['stok']; ?></td>
                                    <td class="text-center">
                                        <?php if ($is_low): ?>
                                            <span class="badge bg-danger-subtle text-danger">Stok Rendah</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning btn-edit"
                                                title="Edit Barang"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditBarang"
                                                data-id="<?= $item['id']; ?>"
                                                data-kode="<?= htmlspecialchars($item['kode_barang']); ?>"
                                                data-nama="<?= htmlspecialchars($item['nama_barang']); ?>"
                                                data-kategori="<?= htmlspecialchars($item['kategori']); ?>"
                                                data-satuan="<?= htmlspecialchars($item['satuan']); ?>"
                                                data-stok="<?= $item['stok']; ?>"
                                                data-min="<?= $item['stok_minimum']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="../process/barang_hapus.php?id=<?= $item['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           title="Hapus Barang"
                                           onclick="return confirm('Yakin ingin menghapus barang <?= htmlspecialchars($item['nama_barang']); ?>?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="../process/barang_tambah.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-1"></i> Tambah Master Barang</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: BRG-005" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama lengkap barang" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Unit / Pcs / Rim / Box" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="0" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Stok Minimum (Alert)</label>
                        <input type="number" name="stok_minimum" class="form-control" value="5" min="1" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Barang -->
<div class="modal fade" id="modalEditBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="../process/barang_edit.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-1"></i> Edit Data Barang</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Barang</label>
                    <input type="text" name="kode_barang" id="edit_kode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-select" required>
                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Satuan</label>
                        <input type="text" name="satuan" id="edit_satuan" class="form-control" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Stok Saat Ini</label>
                        <input type="number" name="stok" id="edit_stok" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="edit_min" class="form-control" min="1" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning btn-sm fw-semibold">Update Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fitur isi otomatis form Modal Edit
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_kode').value = this.dataset.kode;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_kategori').value = this.dataset.kategori;
            document.getElementById('edit_satuan').value = this.dataset.satuan;
            document.getElementById('edit_stok').value = this.dataset.stok;
            document.getElementById('edit_min').value = this.dataset.min;
        });
    });

    // Fitur Pencarian & Filter Kategori Real-time di Tabel
    const searchInput = document.getElementById('searchInput');
    const filterKategori = document.getElementById('filterKategori');
    const rows = document.querySelectorAll('#tabelBarang tbody tr');

    function filterTable() {
        const keyword = searchInput.value.toLowerCase();
        const kategori = filterKategori.value.toLowerCase();

        rows.forEach(row => {
            const kode = row.cells[1].textContent.toLowerCase();
            const nama = row.cells[2].textContent.toLowerCase();
            const kat = row.cells[3].textContent.toLowerCase();

            const matchKeyword = kode.includes(keyword) || nama.includes(keyword);
            const matchKategori = kategori === '' || kat.includes(kategori);

            row.style.display = (matchKeyword && matchKategori) ? '' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filterTable);
    filterKategori.addEventListener('change', filterTable);
</script>
</body>
</html>