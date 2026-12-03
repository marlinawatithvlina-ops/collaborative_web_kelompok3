<?php
session_start();
$nama_user =$_SESSION['nama'] ?? 'Budi Santoso';
$role_user =$_SESSION['role'] ?? 'Admin';

// Data simulasi barang (nanti diganti query SELECT dari database)
$daftar_barang = [
    ['id' => 1, 'kode' => 'BRG-001', 'nama' => 'Laptop Lenovo ThinkPad X1', 'satuan' => 'Unit', 'stok' => 15],
    ['id' => 3, 'kode' => 'BRG-003', 'nama' => 'Mouse Wireless Logitech M331', 'satuan' => 'Unit', 'stok' => 4],
];

// Data simulasi riwayat penerimaan
$riwayat_penerimaan = [
    ['kode_trx' => 'TRM-20261203-01', 'tanggal' => '03 Des 2026', 'barang' => 'Laptop Lenovo ThinkPad X1', 'jumlah' => '+10 Unit', 'sumber' => 'PO-2026-118 (PT Maju Jaya)', 'petugas' => 'Andi'],
    
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Barang - Sistem Inventori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { width: 260px; min-height: 100vh; background: #0f172a; color: #cbd5e1; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { padding: 1.5rem; font-size: 1.2rem; font-weight: 700; color: #ffffff; border-bottom: 1px solid #1e293b; display: flex; align-items: center; gap: 10px; }
        .sidebar-heading { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 1.2rem 1.5rem 0.5rem; font-weight: 700; }
        .sidebar .nav-link { color: #cbd5e1; padding: 0.7rem 1.5rem; display: flex; align-items: center; gap: 12px; font-size: 0.92rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #1e293b; color: #ffffff; border-left: 4px solid #3b82f6; }
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar { background: #ffffff; padding: 0.9rem 2rem; border-bottom: 1px solid #e2e8f0; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03); }
        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-box-seam-fill text-primary"></i>
        <span>INVENTORI PRO</span>
    </div>
    <div class="mt-2">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
        <div class="sidebar-heading">Master Data (Admin)</div>
        <a href="barang.php" class="nav-link"><i class="bi bi-box"></i> Data Master Barang</a>
        <a href="kategori.php" class="nav-link"><i class="bi bi-tags"></i> Kategori Barang</a>
        <div class="sidebar-heading">Aktivitas Stok (Petugas)</div>
        <a href="penerimaan.php" class="nav-link active"><i class="bi bi-box-arrow-in-down text-success"></i> Penerimaan Barang</a>
        <a href="pengeluaran.php" class="nav-link"><i class="bi bi-box-arrow-up text-danger"></i> Pengeluaran Barang</a>
        <a href="penyesuaian.php" class="nav-link"><i class="bi bi-sliders text-warning"></i> Penyesuaian Stok</a>
        <div class="sidebar-heading">Laporan & Dokumentasi</div>
        <a href="laporan_stok.php" class="nav-link"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok</a>
        <a href="riwayat_transaksi.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
        <a href="berita_acara.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Berita Acara Sistem</a>
    </div>
</nav>

<div class="main-content">
    <header class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Penerimaan Barang (Stok Masuk)</h5>
            <small class="text-muted">Catat barang masuk dari supplier / pembelian untuk menambah stok</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold small text-dark"><?= htmlspecialchars($nama_user); ?></div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($role_user); ?></span>
            </div>
            <a href="login.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </header>

    <div class="container-fluid p-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Penerimaan -->
            <div class="col-lg-4">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-success"><i class="bi bi-box-arrow-in-down me-1"></i> Form Penerimaan Barang</h6>
                    </div>
                    <div class="card-body">
                        <form action="../process/penerimaan_simpan.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">No. Referensi / Dokumen</label>
                                <input type="text" name="no_referensi" class="form-control form-control-sm" value="TRM-<?= date('YmdHis'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tanggal Terima</label>
                                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Pilih Barang</label>
                                <select name="barang_id" id="pilihBarangMasuk" class="form-select form-select-sm" required>
                                    <option value="" data-stok="0" data-satuan="">-- Pilih Barang --</option>
                                    <?php foreach ($daftar_barang as$b): ?>
                                        <option value="<?= $b['id']; ?>" data-stok="<?= $b['stok']; ?>" data-satuan="<?= htmlspecialchars($b['satuan']); ?>">
                                            <?= htmlspecialchars($b['kode'] . ' - ' .$b['nama']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Stok Saat Ini</label>
                                    <input type="text" id="stokSaatIniMasuk" class="form-control form-control-sm bg-light" value="0" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Jumlah Masuk</label>
                                    <input type="number" name="jumlah" id="jumlahMasuk" class="form-control form-control-sm" min="1" placeholder="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="p-2 rounded bg-success-subtle text-success-emphasis small">
                                    Estimasi Stok Setelah Diterima: <strong id="estimasiStokMasuk">0</strong> <span id="satuanMasuk"></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Sumber / Supplier / Catatan</label>
                                <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Contoh: Pengiriman PO-119 dari supplier"></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Penerimaan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Riwayat Penerimaan -->
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-dark">Riwayat Penerimaan Barang Terbaru</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No. Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Barang</th>
                                        <th class="text-end">Jumlah</th>
                                        <th>Keterangan</th>
                                        <th>Petugas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat_penerimaan as$r): ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold text-primary small"><?= htmlspecialchars($r['kode_trx']); ?></td>
                                            <td class="small"><?= htmlspecialchars($r['tanggal']); ?></td>
                                            <td class="fw-medium small"><?= htmlspecialchars($r['barang']); ?></td>
                                            <td class="text-end fw-bold text-success small"><?= htmlspecialchars($r['jumlah']); ?></td>
                                            <td class="text-muted small"><?= htmlspecialchars($r['sumber']); ?></td>
                                            <td class="small"><?= htmlspecialchars($r['petugas']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const selectMasuk = document.getElementById('pilihBarangMasuk');
    const stokSaatIniMasuk = document.getElementById('stokSaatIniMasuk');
    const jumlahMasuk = document.getElementById('jumlahMasuk');
    const estimasiStokMasuk = document.getElementById('estimasiStokMasuk');
    const satuanMasuk = document.getElementById('satuanMasuk');

    function updateEstimasiMasuk() {
        const opt = selectMasuk.options[selectMasuk.selectedIndex];
        const stokAwal = parseInt(opt.dataset.stok || 0, 10);
        const satuan = opt.dataset.satuan || '';
        const tambah = parseInt(jumlahMasuk.value || 0, 10);

        stokSaatIniMasuk.value = stokAwal + (satuan ? ' ' + satuan : '');
        estimasiStokMasuk.textContent = stokAwal + (tambah > 0 ? tambah : 0);
        satuanMasuk.textContent = satuan;
    }

    selectMasuk.addEventListener('change', updateEstimasiMasuk);
    jumlahMasuk.addEventListener('input', updateEstimasiMasuk);
</script>
</body>
</html>