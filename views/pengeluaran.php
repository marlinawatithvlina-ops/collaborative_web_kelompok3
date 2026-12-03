<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Admin';

// Data simulasi barang
$daftar_barang = [
    ['id' => 1, 'kode' => 'BRG-001', 'nama' => 'Laptop Lenovo ThinkPad X1', 'satuan' => 'Unit', 'stok' => 15],
    ['id' => 2, 'kode' => 'BRG-002', 'nama' => 'Kertas HVS A4 80gsm', 'satuan' => 'Rim', 'stok' => 45],
    ['id' => 3, 'kode' => 'BRG-003', 'nama' => 'Mouse Wireless Logitech M331', 'satuan' => 'Unit', 'stok' => 4],
    ['id' => 4, 'kode' => 'BRG-004', 'nama' => 'Tinta Printer Epson 003 Black', 'satuan' => 'Botol', 'stok' => 12],
];

// Data simulasi riwayat pengeluaran
$riwayat_pengeluaran = [
    ['kode_trx' => 'KLR-20261203-01', 'tanggal' => '03 Des 2026', 'barang' => 'Kertas HVS A4 80gsm', 'jumlah' => '-15 Rim', 'tujuan' => 'Divisi Administrasi', 'petugas' => 'Andi'],
    ['kode_trx' => 'KLR-20261202-02', 'tanggal' => '02 Des 2026', 'barang' => 'Tinta Printer Epson 003 Black', 'jumlah' => '-3 Botol', 'tujuan' => 'Operasional Cabang', 'petugas' => 'Andi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran Barang - Sistem Inventori</title>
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
        <a href="penerimaan.php" class="nav-link"><i class="bi bi-box-arrow-in-down text-success"></i> Penerimaan Barang</a>
        <a href="pengeluaran.php" class="nav-link active"><i class="bi bi-box-arrow-up text-danger"></i> Pengeluaran Barang</a>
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
            <h5 class="mb-0 fw-bold text-dark">Pengeluaran Barang (Stok Keluar)</h5>
            <small class="text-muted">Catat barang keluar untuk kebutuhan unit/divisi/pengiriman</small>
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
            <!-- Form Pengeluaran -->
            <div class="col-lg-4">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-danger"><i class="bi bi-box-arrow-up me-1"></i> Form Pengeluaran Barang</h6>
                    </div>
                    <div class="card-body">
                        <form action="../process/pengeluaran_simpan.php" method="POST" id="formPengeluaran">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">No. Referensi / Bukti Keluar</label>
                                <input type="text" name="no_referensi" class="form-control form-control-sm" value="KLR-<?= date('YmdHis'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tanggal Keluar</label>
                                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Pilih Barang</label>
                                <select name="barang_id" id="pilihBarangKeluar" class="form-select form-select-sm" required>
                                    <option value="" data-stok="0" data-satuan="">-- Pilih Barang --</option>
                                    <?php foreach ($daftar_barang as $b): ?>
                                        <option value="<?= $b['id']; ?>" data-stok="<?= $b['stok']; ?>" data-satuan="<?= htmlspecialchars($b['satuan']); ?>">
                                            <?= htmlspecialchars($b['kode'] . ' - ' . $b['nama'] . ' (Stok: ' . $b['stok'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Stok Tersedia</label>
                                    <input type="text" id="stokTersediaKeluar" class="form-control form-control-sm bg-light" value="0" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Jumlah Keluar</label>
                                    <input type="number" name="jumlah" id="jumlahKeluar" class="form-control form-control-sm" min="1" placeholder="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="p-2 rounded bg-danger-subtle text-danger-emphasis small" id="infoKeluarBox">
                                    Estimasi Sisa Stok: <strong id="sisaStokKeluar">0</strong> <span id="satuanKeluar"></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tujuan / Penerima / Catatan</label>
                                <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Contoh: Permintaan unit operasional / cabang" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger btn-sm fw-semibold" id="btnSimpanKeluar">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Pengeluaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pengeluaran -->
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-dark">Riwayat Pengeluaran Barang Terbaru</h6>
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
                                        <th>Tujuan / Catatan</th>
                                        <th>Petugas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat_pengeluaran as $r): ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold text-primary small"><?= htmlspecialchars($r['kode_trx']); ?></td>
                                            <td class="small"><?= htmlspecialchars($r['tanggal']); ?></td>
                                            <td class="fw-medium small"><?= htmlspecialchars($r['barang']); ?></td>
                                            <td class="text-end fw-bold text-danger small"><?= htmlspecialchars($r['jumlah']); ?></td>
                                            <td class="text-muted small"><?= htmlspecialchars($r['tujuan']); ?></td>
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
    const selectKeluar = document.getElementById('pilihBarangKeluar');
    const stokTersediaKeluar = document.getElementById('stokTersediaKeluar');
    const jumlahKeluar = document.getElementById('jumlahKeluar');
    const sisaStokKeluar = document.getElementById('sisaStokKeluar');
    const satuanKeluar = document.getElementById('satuanKeluar');
    const btnSimpanKeluar = document.getElementById('btnSimpanKeluar');

    function updateEstimasiKeluar() {
        const opt = selectKeluar.options[selectKeluar.selectedIndex];
        const stokAwal = parseInt(opt.dataset.stok || 0, 10);
        const satuan = opt.dataset.satuan || '';
        const keluar = parseInt(jumlahKeluar.value || 0, 10);
        const sisa = stokAwal - (keluar > 0 ? keluar : 0);

        stokTersediaKeluar.value = stokAwal + (satuan ? ' ' + satuan : '');
        sisaStokKeluar.textContent = sisa;
        satuanKeluar.textContent = satuan;

        if (keluar > stokAwal) {
            sisaStokKeluar.textContent = sisa + ' (Melebihi stok tersedia!)';
            btnSimpanKeluar.disabled = true;
        } else {
            btnSimpanKeluar.disabled = false;
        }
    }

    selectKeluar.addEventListener('change', updateEstimasiKeluar);
    jumlahKeluar.addEventListener('input', updateEstimasiKeluar);
</script>
</body>
</html>