<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Manajer';

// Data simulasi laporan stok (nanti diganti query SELECT dari database)
$laporan_stok = [
    [
        'kode_barang' => 'BRG-001',
        'nama_barang' => 'Laptop Lenovo ThinkPad X1',
        'kategori' => 'Elektronik',
        'satuan' => 'Unit',
        'stok_awal' => 10,
        'masuk' => 15,
        'keluar' => 10,
        'penyesuaian' => 0,
        'stok_akhir' => 15,
        'stok_minimum' => 5
    ],
    [
        'kode_barang' => 'BRG-002',
        'nama_barang' => 'Kertas HVS A4 80gsm',
        'kategori' => 'ATK',
        'satuan' => 'Rim',
        'stok_awal' => 30,
        'masuk' => 45,
        'keluar' => 32,
        'penyesuaian' => 2,
        'stok_akhir' => 45,
        'stok_minimum' => 20
    ],
    [
        'kode_barang' => 'BRG-003',
        'nama_barang' => 'Mouse Wireless Logitech M331',
        'kategori' => 'Aksesoris',
        'satuan' => 'Unit',
        'stok_awal' => 10,
        'masuk' => 5,
        'keluar' => 10,
        'penyesuaian' => -1,
        'stok_akhir' => 4,
        'stok_minimum' => 10
    ],
    [
        'kode_barang' => 'BRG-004',
        'nama_barang' => 'Tinta Printer Epson 003 Black',
        'kategori' => 'ATK',
        'satuan' => 'Botol',
        'stok_awal' => 8,
        'masuk' => 10,
        'keluar' => 6,
        'penyesuaian' => 0,
        'stok_akhir' => 12,
        'stok_minimum' => 8
    ]
];

$total_item = count($laporan_stok);
$stok_rendah = count(array_filter($laporan_stok, fn($row) => $row['stok_akhir'] <= $row['stok_minimum']));
$total_stok_akhir = array_sum(array_column($laporan_stok, 'stok_akhir'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok - Sistem Inventori</title>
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
        <a href="laporan_stok.php" class="nav-link active"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok</a>
        <a href="riwayat_transaksi.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
        <a href="berita_acara.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Berita Acara Sistem</a>
    </div>
</nav>

<div class="main-content">
    <header class="topbar d-flex justify-content-between align-items-center no-print">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Laporan Stok Barang</h5>
            <small class="text-muted">Rekapitulasi stok awal, penerimaan, pengeluaran, penyesuaian, dan stok akhir</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
            <a href="login.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </header>

    <div class="container-fluid p-4">
        <!-- Ringkasan Singkat -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <span class="text-muted small fw-semibold">Jumlah Jenis Barang</span>
                    <h4 class="fw-bold mb-0 mt-1"><?= $total_item; ?> Item</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <span class="text-muted small fw-semibold">Total Kuantitas Stok Akhir</span>
                    <h4 class="fw-bold mb-0 mt-1 text-primary"><?= $total_stok_akhir; ?></h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <span class="text-muted small fw-semibold">Item Perlu Restok (Stok Rendah)</span>
                    <h4 class="fw-bold mb-0 mt-1 text-danger"><?= $stok_rendah; ?> Item</h4>
                </div>
            </div>
        </div>

        <!-- Tabel Laporan Stok -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Laporan Posisi & Mutasi Stok Barang</h6>
                    <small class="text-muted">Periode: Desember 2026 | Dicetak oleh: <?= htmlspecialchars($nama_user); ?> (<?= htmlspecialchars($role_user); ?>)</small>
                </div>
                <div class="d-flex gap-2 no-print">
                    <input type="text" id="cariLaporanStok" class="form-control form-control-sm" placeholder="Cari barang / kategori...">
                    <select id="filterStatusStok" class="form-select form-select-sm" style="width: 170px;">
                        <option value="">Semua Status</option>
                        <option value="aman">Stok Aman</option>
                        <option value="rendah">Stok Rendah</option>
                    </select>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelLaporanStok">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th class="text-end">Awal</th>
                                <th class="text-end text-success">Masuk</th>
                                <th class="text-end text-danger">Keluar</th>
                                <th class="text-end text-warning-emphasis">Sesuai</th>
                                <th class="text-end">Stok Akhir</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporan_stok as $row): ?>
                                <?php
                                    $is_low = $row['stok_akhir'] <= $row['stok_minimum'];
                                    $status_key = $is_low ? 'rendah' : 'aman';
                                    $sesuai_fmt = ($row['penyesuaian'] > 0 ? '+' : '') . $row['penyesuaian'];
                                ?>
                                <tr data-status="<?= $status_key; ?>">
                                    <td class="ps-3 fw-semibold text-primary small"><?= htmlspecialchars($row['kode_barang']); ?></td>
                                    <td class="fw-medium small"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td class="small"><?= htmlspecialchars($row['kategori']); ?></td>
                                    <td class="small"><?= htmlspecialchars($row['satuan']); ?></td>
                                    <td class="text-end small"><?= (int)$row['stok_awal']; ?></td>
                                    <td class="text-end text-success fw-semibold small">+<?= (int)$row['masuk']; ?></td>
                                    <td class="text-end text-danger fw-semibold small">-<?= (int)$row['keluar']; ?></td>
                                    <td class="text-end text-warning-emphasis fw-semibold small"><?= htmlspecialchars($sesuai_fmt); ?></td>
                                    <td class="text-end fw-bold small"><?= (int)$row['stok_akhir']; ?></td>
                                    <td class="text-center">
                                        <?php if ($is_low): ?>
                                            <span class="badge bg-danger-subtle text-danger">Stok Rendah</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success">Aman</span>
                                        <?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const cariStok = document.getElementById('cariLaporanStok');
    const filterStatus = document.getElementById('filterStatusStok');
    const rowsStok = document.querySelectorAll('#tabelLaporanStok tbody tr');

    function filterLaporanStok() {
        const q = cariStok.value.toLowerCase();
        const st = filterStatus.value;

        rowsStok.forEach(tr => {
            const kode = tr.cells[0].textContent.toLowerCase();
            const nama = tr.cells[1].textContent.toLowerCase();
            const kat = tr.cells[2].textContent.toLowerCase();
            const rowStatus = tr.dataset.status;

            const cocokTeks = kode.includes(q) || nama.includes(q) || kat.includes(q);
            const cocokStatus = st === '' || rowStatus === st;

            tr.style.display = (cocokTeks && cocokStatus) ? '' : 'none';
        });
    }

    cariStok.addEventListener('keyup', filterLaporanStok);
    filterStatus.addEventListener('change', filterLaporanStok);
</script>
</body>
</html>