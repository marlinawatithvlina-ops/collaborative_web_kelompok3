<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Manajer';

// Data simulasi gabungan seluruh transaksi stok
$riwayat_transaksi = [
    [
        'kode_trx' => 'TRM-20261203-01',
        'tanggal' => '2026-12-03',
        'jenis' => 'Penerimaan',
        'barang' => 'Laptop Lenovo ThinkPad X1',
        'perubahan' => '+10 Unit',
        'keterangan' => 'PO-2026-118 (PT Maju Jaya)',
        'petugas' => 'Andi'
    ],
    [
        'kode_trx' => 'ADJ-20261203-01',
        'tanggal' => '2026-12-03',
        'jenis' => 'Penyesuaian',
        'barang' => 'Mouse Wireless Logitech M331',
        'perubahan' => '-1 Unit',
        'keterangan' => 'Barang rusak saat pengecekan',
        'petugas' => 'Budi Santoso'
    ],

];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Sistem Inventori</title>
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

        @media print {
            body { background: #ffffff !important; }
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; }
            .container-fluid { padding: 0 !important; }
            .card-custom { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<nav class="sidebar no-print">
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
        <a href="pengeluaran.php" class="nav-link"><i class="bi bi-box-arrow-up text-danger"></i> Pengeluaran Barang</a>
        <a href="penyesuaian.php" class="nav-link"><i class="bi bi-sliders text-warning"></i> Penyesuaian Stok</a>
        <div class="sidebar-heading">Laporan & Dokumentasi</div>
        <a href="laporan_stok.php" class="nav-link"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok</a>
        <a href="riwayat_transaksi.php" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
        <a href="berita_acara.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Berita Acara Sistem</a>
    </div>
</nav>

<div class="main-content">
    <header class="topbar d-flex justify-content-between align-items-center no-print">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Riwayat Transaksi Stok</h5>
            <small class="text-muted">Audit log lengkap seluruh penerimaan, pengeluaran, dan penyesuaian barang</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
            <a href="login.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </header>

    <div class="container-fluid p-4">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark">Daftar Riwayat Transaksi</h6>
                <div class="d-flex flex-wrap gap-2 no-print">
                    <input type="text" id="cariRiwayat" class="form-control form-control-sm" placeholder="Cari kode, barang, petugas...">
                    <select id="filterJenisTrx" class="form-select form-select-sm" style="width: 170px;">
                        <option value="">Semua Aktivitas</option>
                        <option value="Penerimaan">Penerimaan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                        <option value="Penyesuaian">Penyesuaian</option>
                    </select>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelRiwayatTrx">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Jenis Aktivitas</th>
                                <th>Nama Barang</th>
                                <th class="text-end">Perubahan</th>
                                <th>Keterangan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat_transaksi as $trx): ?>
                                <?php
                                    $badge = match($trx['jenis']) {
                                        'Penerimaan' => 'bg-success-subtle text-success',
                                        'Pengeluaran' => 'bg-danger-subtle text-danger',
                                        default => 'bg-warning-subtle text-warning-emphasis'
                                    };
                                    $warna_angka = match($trx['jenis']) {
                                        'Penerimaan' => 'text-success',
                                        'Pengeluaran' => 'text-danger',
                                        default => 'text-warning-emphasis'
                                    };
                                ?>
                                <tr>
                                    <td class="ps-3 fw-semibold text-primary small"><?= htmlspecialchars($trx['kode_trx']); ?></td>
                                    <td class="small"><?= htmlspecialchars($trx['tanggal']); ?></td>
                                    <td><span class="badge <?= $badge; ?>"><?= htmlspecialchars($trx['jenis']); ?></span></td>
                                    <td class="fw-medium small"><?= htmlspecialchars($trx['barang']); ?></td>
                                    <td class="text-end fw-bold small <?= $warna_angka; ?>"><?= htmlspecialchars($trx['perubahan']); ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($trx['keterangan']); ?></td>
                                    <td class="small"><?= htmlspecialchars($trx['petugas']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const cariRiwayat = document.getElementById('cariRiwayat');
    const filterJenis = document.getElementById('filterJenisTrx');
    const rowsTrx = document.querySelectorAll('#tabelRiwayatTrx tbody tr');

    function filterRiwayat() {
        const q = cariRiwayat.value.toLowerCase();
        const jenis = filterJenis.value.toLowerCase();

        rowsTrx.forEach(tr => {
            const kode = tr.cells[0].textContent.toLowerCase();
            const jenisRow = tr.cells[2].textContent.toLowerCase();
            const barang = tr.cells[3].textContent.toLowerCase();
            const ket = tr.cells[5].textContent.toLowerCase();
            const petugas = tr.cells[6].textContent.toLowerCase();

            const cocokTeks = kode.includes(q) || barang.includes(q) || ket.includes(q) || petugas.includes(q);
            const cocokJenis = jenis === '' || jenisRow.includes(jenis);

            tr.style.display = (cocokTeks && cocokJenis) ? '' : 'none';
        });
    }

    cariRiwayat.addEventListener('keyup', filterRiwayat);
    filterJenis.addEventListener('change', filterRiwayat);
</script>
</body>
</html>