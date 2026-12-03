<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Admin';

// Data simulasi kategori barang (nanti diganti dengan query SELECT dari database)
$daftar_kategori = [
    [
        'id' => 1,
        'kode_kategori' => 'KAT-01',
        'nama_kategori' => 'Elektronik',
        'deskripsi' => 'Perangkat keras komputer, laptop, printer, dan peralatan elektronik kantor',
        'jumlah_barang' => 24
    ],
    [
        'id' => 3,
        'kode_kategori' => 'KAT-02',
        'nama_kategori' => 'Aksesoris',
        'deskripsi' => 'Mouse, keyboard, kabel, adaptor, dan perlengkapan pendukung perangkat',
        'jumlah_barang' => 19
    ],
    
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Barang - Sistem Inventori</title>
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
        <a href="barang.php" class="nav-link">
            <i class="bi bi-box"></i> Data Master Barang
        </a>
        <a href="kategori.php" class="nav-link active">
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
            <h5 class="mb-0 fw-bold text-dark">Kategori Barang</h5>
            <small class="text-muted">Kelompokkan jenis barang untuk mempermudah pengelolaan stok dan laporan</small>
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

        <!-- Notifikasi Alert -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Card Tabel Kategori -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark">Daftar Kategori Barang</h6>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                </button>
            </div>

            <div class="card-body">
                <!-- Pencarian -->
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchKategori" class="form-control" placeholder="Cari kode, nama, atau keterangan kategori...">
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Kategori -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelKategori">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 6%;">No</th>
                                <th style="width: 14%;">Kode</th>
                                <th style="width: 22%;">Nama Kategori</th>
                                <th style="width: 34%;">Deskripsi</th>
                                <th style="width: 12%;" class="text-center">Jumlah Item</th>
                                <th style="width: 12%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($daftar_kategori as $kat): ?>
                                <tr>
                                    <td class="ps-3"><?= $no++; ?></td>
                                    <td class="fw-semibold text-primary"><?= htmlspecialchars($kat['kode_kategori']); ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($kat['nama_kategori']); ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($kat['deskripsi']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info-subtle text-info-emphasis"><?= (int)$kat['jumlah_barang']; ?> Barang</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning btn-edit-kat"
                                                title="Edit Kategori"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditKategori"
                                                data-id="<?= $kat['id']; ?>"
                                                data-kode="<?= htmlspecialchars($kat['kode_kategori']); ?>"
                                                data-nama="<?= htmlspecialchars($kat['nama_kategori']); ?>"
                                                data-deskripsi="<?= htmlspecialchars($kat['deskripsi']); ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="../process/kategori_hapus.php?id=<?= $kat['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           title="Hapus Kategori"
                                           onclick="return confirm('Yakin ingin menghapus kategori <?= htmlspecialchars($kat['nama_kategori']); ?>?');">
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

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="../process/kategori_tambah.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-1"></i> Tambah Kategori Barang</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Kategori</label>
                    <input type="text" name="kode_kategori" class="form-control" placeholder="Contoh: KAT-06" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Peralatan Kebersihan" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Keterangan singkat jenis barang dalam kategori ini"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="../process/kategori_edit.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-1"></i> Edit Kategori Barang</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_kat_id">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Kategori</label>
                    <input type="text" name="kode_kategori" id="edit_kat_kode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_kat_nama" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_kat_deskripsi" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning btn-sm fw-semibold">Update Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Isi otomatis Modal Edit Kategori
    document.querySelectorAll('.btn-edit-kat').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_kat_id').value = this.dataset.id;
            document.getElementById('edit_kat_kode').value = this.dataset.kode;
            document.getElementById('edit_kat_nama').value = this.dataset.nama;
            document.getElementById('edit_kat_deskripsi').value = this.dataset.deskripsi;
        });
    });

    // Pencarian real-time di tabel kategori
    const searchKatInput = document.getElementById('searchKategori');
    const katRows = document.querySelectorAll('#tabelKategori tbody tr');

    searchKatInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        katRows.forEach(row => {
            const kode = row.cells[1].textContent.toLowerCase();
            const nama = row.cells[2].textContent.toLowerCase();
            const desc = row.cells[3].textContent.toLowerCase();
            row.style.display = (kode.includes(keyword) || nama.includes(keyword) || desc.includes(keyword)) ? '' : 'none';
        });
    });
</script>
</body>
</html>