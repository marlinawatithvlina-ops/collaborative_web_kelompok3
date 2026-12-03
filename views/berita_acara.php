<?php
session_start();
$nama_user = $_SESSION['nama'] ?? 'Budi Santoso';
$role_user = $_SESSION['role'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Perubahan Sistem - Sistem Inventori</title>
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
        /* Dokumen Kertas Styling */
        .document-sheet {
            background: #ffffff;
            max-width: 960px;
            margin: 0 auto;
            padding: 45px 55px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            color: #1e293b;
            font-size: 0.92rem;
            line-height: 1.55;
        }
        .kop-surat {
            border-bottom: 3px double #0f172a;
            padding-bottom: 12px;
            margin-bottom: 24px;
            text-align: center;
        }
        .doc-section-title {
            font-weight: 700;
            font-size: 0.98rem;
            margin-top: 22px;
            margin-bottom: 10px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .table-doc th, .table-doc td {
            border: 1px solid #94a3b8 !important;
            padding: 8px 10px;
            vertical-align: top;
            font-size: 0.88rem;
        }
        .table-doc thead th {
            background-color: #f1f5f9;
            font-weight: 700;
            color: #0f172a;
        }
        .ttd-box {
            min-height: 75px;
        }

        /* Mode Cetak / Print PDF */
        @media print {
            body {
                background: #ffffff !important;
            }
            .sidebar, .topbar, .no-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
            }
            .container-fluid {
                padding: 0 !important;
            }
            .document-sheet {
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .main-content { margin-left: 0; }
            .document-sheet { padding: 20px; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar no-print">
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
        <a href="berita_acara.php" class="nav-link active">
            <i class="bi bi-file-earmark-text"></i> Berita Acara Sistem
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <header class="topbar d-flex justify-content-between align-items-center no-print">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Dokumen Berita Acara Perubahan Sistem</h5>
            <small class="text-muted">Spesifikasi serah terima UI/UX Login & Dashboard Sistem Inventori</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </header>

    <!-- Area Dokumen Berita Acara -->
    <div class="container-fluid p-4">
        <div class="document-sheet">

            <!-- Kop Surat -->
            <div class="kop-surat">
                <div class="text-uppercase fw-bold text-muted small mb-1">[KOP SURAT / LOGO INSTANSI / PERUSAHAAN]</div>
                <h5 class="fw-bold mb-1 text-dark">BERITA ACARA PERUBAHAN SISTEM/PROGRAM BERBASIS WEB</h5>
                <div class="fw-semibold">Nomor: 001/BA-PERUBAHAN/INV/XII/2026</div>
            </div>

            <!-- Pembuka -->
            <p class="mb-3" style="text-align: justify;">
                Pada hari ini, <strong>Kamis</strong>, tanggal <strong>03-Desember-2026</strong>, bertempat di <strong>Ruang Rapat / Lingkungan Pengembangan Proyek</strong>, telah dilaksanakan serah terima usulan dan/atau spesifikasi perubahan sistem/program berbasis web dari <strong>Tim Perumus</strong> kepada <strong>Tim Pengembang/Pelaksana</strong>, dengan rincian sebagai berikut.
            </p>

            <!-- I. IDENTITAS KEGIATAN -->
            <div class="doc-section-title">I. IDENTITAS KEGIATAN</div>
            <table class="table table-doc mb-3">
                <thead>
                    <tr>
                        <th style="width: 35%;">Uraian</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Nama sistem/aplikasi</strong></td>
                        <td>Aplikasi Sistem Inventori Berbasis Web</td>
                    </tr>
                    <tr>
                        <td><strong>Modul/fitur yang diubah</strong></td>
                        <td>Halaman Login (<code>view/login.php</code>) dan Halaman Dashboard (<code>view/dashboard.php</code>)</td>
                    </tr>
                    <tr>
                        <td><strong>Unit pemilik proses/bisnis</strong></td>
                        <td>Bagian Operasional / Gudang & Manajemen Inventori</td>
                    </tr>
                    <tr>
                        <td><strong>Versi/lingkungan sistem saat ini</strong></td>
                        <td>v1.0 / Development & Staging</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal pengajuan perubahan</strong></td>
                        <td>03 Desember 2026</td>
                    </tr>
                    <tr>
                        <td><strong>Target pelaksanaan</strong></td>
                        <td>Desember 2026</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis perubahan</strong></td>
                        <td>
                            <div class="d-flex flex-wrap gap-3">
                                <span><i class="bi bi-check-square-fill text-primary"></i> Penambahan fitur</span>
                                <span><i class="bi bi-square"></i> Perubahan proses</span>
                                <span><i class="bi bi-square"></i> Perbaikan bug</span>
                                <span><i class="bi bi-check-square-fill text-primary"></i> UI/UX</span>
                                <span><i class="bi bi-square"></i> Keamanan</span>
                                <span><i class="bi bi-square"></i> Lainnya: .................</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- II. LATAR BELAKANG DAN TUJUAN PERUBAHAN -->
            <div class="doc-section-title">II. LATAR BELAKANG DAN TUJUAN PERUBAHAN</div>
            <p style="text-align: justify;">
                Sistem inventori perusahaan membutuhkan pengelolaan stok barang pada aktivitas penerimaan, pengeluaran, dan penyesuaian stok dengan pembagian peran <strong>Admin</strong> (master barang & kategori), <strong>Petugas</strong> (pencatatan transaksi), dan <strong>Manajer</strong> (laporan stok & riwayat transaksi). Sebelumnya, antarmuka <code>view/login.php</code> dan <code>view/dashboard.php</code> belum memiliki tata letak visual yang terstruktur sesuai alur kerja tersebut. Tujuan perubahan ini adalah menyediakan halaman autentikasi yang bersih serta dashboard terpusat dengan navigasi sidebar, ringkasan KPI stok, grafik tren, dan riwayat transaksi terkini.
            </p>

            <!-- III. RINCIAN PERUBAHAN (BEFORE / AFTER) -->
            <div class="doc-section-title">III. RINCIAN PERUBAHAN (BEFORE / AFTER)</div>
            <table class="table table-doc mb-3">
                <thead>
                    <tr>
                        <th style="width: 5%;" class="text-center">No.</th>
                        <th style="width: 20%;">Lokasi / menu / proses</th>
                        <th style="width: 25%;">BEFORE (kondisi saat ini)</th>
                        <th style="width: 25%;">AFTER (kondisi yang diharapkan)</th>
                        <th style="width: 25%;">Kriteria penerimaan / catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td><code>view/login.php</code><br>(Halaman Masuk)</td>
                        <td>Belum tersedia tampilan form login yang terstruktur dan konsisten dengan identitas sistem inventori.</td>
                        <td>Tersedia form login terpusat (input kredensial, tombol masuk, tema biru tua & aksen emas) yang terhubung ke proses login.</td>
                        <td>Form tampil rapi di layar desktop/mobile, validasi wajib isi aktif, dan alur submit mengarah ke proses autentikasi.</td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td><code>view/dashboard.php</code><br>(Navigasi & Header)</td>
                        <td>Belum ada tata letak dashboard utama untuk membedakan alur kerja antar peran.</td>
                        <td>Tersedia sidebar navigasi (Dashboard, Master Data, Aktivitas Stok, Laporan) serta topbar info pengguna & logout.</td>
                        <td>Seluruh tautan menu mengarah ke modul yang sesuai dan identitas peran pengguna tampil dengan benar.</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td><code>view/dashboard.php</code><br>(KPI, Tren & Tabel Aktivitas)</td>
                        <td>Belum tersedia ringkasan status stok dan riwayat transaksi pada halaman utama.</td>
                        <td>Tersedia kartu statistik (Total Barang, Penerimaan, Pengeluaran, Penyesuaian) dan tabel riwayat transaksi terbaru.</td>
                        <td>Komponen KPI dan tabel tampil proporsional serta siap dihubungkan dengan query database inventori.</td>
                    </tr>
                </tbody>
            </table>

            <!-- IV. RUANG LINGKUP DAN SPESIFIKASI PERUBAHAN -->
            <div class="doc-section-title">IV. RUANG LINGKUP DAN SPESIFIKASI PERUBAHAN</div>
            <table class="table table-doc mb-3">
                <thead>
                    <tr>
                        <th style="width: 28%;">Aspek</th>
                        <th>Rincian / ketentuan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Fungsi dan alur proses</strong></td>
                        <td>Pengguna masuk melalui <code>view/login.php</code> menuju <code>view/dashboard.php</code> untuk mengakses menu master data, transaksi stok (penerimaan, pengeluaran, penyesuaian), dan laporan sesuai peran (Admin, Petugas, Manajer).</td>
                    </tr>
                    <tr>
                        <td><strong>Tampilan / UI/UX</strong></td>
                        <td>Menggunakan framework Bootstrap 5 & Bootstrap Icons dengan layout responsif, kartu KPI, dan tabel riwayat aktivitas yang mudah dibaca.</td>
                    </tr>
                    <tr>
                        <td><strong>Data dan basis data</strong></td>
                        <td>Menyesuaikan antarmuka agar siap terhubung dengan skema relasional database inventori (tabel pengguna, barang, kategori, dan transaksi stok).</td>
                    </tr>
                    <tr>
                        <td><strong>Integrasi / API</strong></td>
                        <td>Form login mengarah ke skrip proses autentikasi backend; komponen dashboard disiapkan untuk menerima data dinamis dari database.</td>
                    </tr>
                    <tr>
                        <td><strong>Keamanan dan akses</strong></td>
                        <td>Menggunakan PHP <code>session</code> untuk identitas/peran pengguna serta sanitasi output (<code>htmlspecialchars</code>) untuk mencegah celah XSS.</td>
                    </tr>
                    <tr>
                        <td><strong>Di luar ruang lingkup</strong></td>
                        <td>Implementasi penuh seluruh halaman CRUD transaksi lanjutan, ekspor laporan PDF/Excel otomatis, serta perubahan skema database di luar modul login dan dashboard.</td>
                    </tr>
                </tbody>
            </table>

            <!-- V. DAMPAK, RISIKO, DAN RENCANA PENANGANAN -->
            <div class="doc-section-title">V. DAMPAK, RISIKO, DAN RENCANA PENANGANAN</div>
            <table class="table table-doc mb-3">
                <thead>
                    <tr>
                        <th style="width: 24%;">Aspek</th>
                        <th style="width: 38%;">Dampak / risiko</th>
                        <th style="width: 38%;">Mitigasi / penanggung jawab</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Pengguna dan operasional</strong></td>
                        <td>Pengguna perlu menyesuaikan diri dengan susunan menu navigasi baru berbasis peran.</td>
                        <td>Sosialisasi singkat alur penggunaan menu sebelum rilis (PIC: Tim Perumus / Analis).</td>
                    </tr>
                    <tr>
                        <td><strong>Data</strong></td>
                        <td>Data simulasi/dummy pada tampilan awal berpotensi tertukar dengan data asli jika belum diganti query.</td>
                        <td>Backup database sebelum integrasi dan verifikasi hasil query (PIC: Database Designer & Backend Dev).</td>
                    </tr>
                    <tr>
                        <td><strong>Keamanan dan integrasi</strong></td>
                        <td>Kesalahan jalur file (<code>path</code>) atau pengecekan session dapat memengaruhi hak akses halaman.</td>
                        <td>Pengujian alur login, logout, dan hak akses peran sebelum rilis (PIC: Backend Dev & Tester).</td>
                    </tr>
                    <tr>
                        <td><strong>Downtime</strong></td>
                        <td>Gangguan layanan minimal karena perubahan berada pada tahap pengembangan modul awal.</td>
                        <td>Uji coba pada lingkungan staging sebelum deploy ke produksi (PIC: Tim Pengembang/Pelaksana).</td>
                    </tr>
                </tbody>
            </table>

            <!-- VI. RENCANA PELAKSANAAN DAN PENGUJIAN -->
            <div class="doc-section-title">VI. RENCANA PELAKSANAAN DAN PENGUJIAN</div>
            <table class="table table-doc mb-2">
                <thead>
                    <tr>
                        <th style="width: 28%;">Tahapan</th>
                        <th style="width: 34%;">Rencana / hasil yang diharapkan</th>
                        <th style="width: 22%;">PIC</th>
                        <th style="width: 16%;">Target tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Analisis dan klarifikasi</td>
                        <td>Spesifikasi UI/UX <code>login.php</code> & <code>dashboard.php</code> disepakati</td>
                        <td>Tim Perumus & Analis</td>
                        <td>03 Des 2026</td>
                    </tr>
                    <tr>
                        <td>Pengembangan / konfigurasi</td>
                        <td>Kode terpasang di lingkungan uji (staging)</td>
                        <td>Frontend & Backend Dev</td>
                        <td>05 Des 2026</td>
                    </tr>
                    <tr>
                        <td>Pengujian internal</td>
                        <td>Uji tampilan responsif, form login, dan integrasi awal</td>
                        <td>Tester & Developer</td>
                        <td>07 Des 2026</td>
                    </tr>
                    <tr>
                        <td>UAT / verifikasi pengguna</td>
                        <td>Pengguna menyatakan tampilan & alur sesuai kriteria</td>
                        <td>Tim Perumus & User</td>
                        <td>09 Des 2026</td>
                    </tr>
                    <tr>
                        <td>Rilis / implementasi</td>
                        <td>Deploy ke sistem produksi dan verifikasi</td>
                        <td>Tim Pengembang</td>
                        <td>10 Des 2026</td>
                    </tr>
                    <tr>
                        <td>Pemantauan pasca-rilis</td>
                        <td>Monitoring log error dan masukan pengguna</td>
                        <td>Tim Pengembang & Tester</td>
                        <td>12 Des 2026</td>
                    </tr>
                </tbody>
            </table>

            <div class="mb-3 small">
                <strong>Kriteria pengujian minimum:</strong>
                <ul class="list-unstyled mt-1 mb-0">
                    <li><i class="bi bi-check-square-fill text-primary me-1"></i> Fungsi baru/perubahan berjalan sesuai spesifikasi dan kriteria penerimaan.</li>
                    <li><i class="bi bi-check-square-fill text-primary me-1"></i> Fungsi lain yang terkait tidak mengalami regresi atau kerusakan.</li>
                    <li><i class="bi bi-check-square-fill text-primary me-1"></i> Hak akses dan validasi data berjalan sesuai ketentuan.</li>
                    <li><i class="bi bi-check-square-fill text-primary me-1"></i> Data sebelum perubahan tetap aman dan konsisten; hasil migrasi diverifikasi bila ada.</li>
                    <li><i class="bi bi-check-square-fill text-primary me-1"></i> Tampilan dapat digunakan pada browser/perangkat yang disepakati.</li>
                </ul>
            </div>

            <!-- VII. DOKUMEN DAN BUKTI PENDUKUNG -->
            <div class="doc-section-title">VII. DOKUMEN DAN BUKTI PENDUKUNG</div>
            <table class="table table-doc mb-3">
                <thead>
                    <tr>
                        <th style="width: 5%;" class="text-center">No.</th>
                        <th style="width: 35%;">Dokumen / bukti</th>
                        <th style="width: 22%;">Ada / tidak</th>
                        <th style="width: 38%;">Keterangan / tautan / lampiran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Dokumen kebutuhan / spesifikasi perubahan</td>
                        <td><i class="bi bi-check-square-fill text-primary"></i> Ada &nbsp; <i class="bi bi-square"></i> Tidak</td>
                        <td>Studi Kasus Sistem Inventori & Kode <code>view/login.php</code>, <code>view/dashboard.php</code></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Screenshot kondisi BEFORE</td>
                        <td><i class="bi bi-square"></i> Ada &nbsp; <i class="bi bi-check-square-fill text-primary"></i> Tidak</td>
                        <td>Modul baru (belum ada antarmuka sebelumnya)</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td>Mockup / screenshot kondisi AFTER</td>
                        <td><i class="bi bi-check-square-fill text-primary"></i> Ada &nbsp; <i class="bi bi-square"></i> Tidak</td>
                        <td>Desain UI/UX Halaman Login & Dashboard Inventori</td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td>Diagram alur / ERD / API (jika relevan)</td>
                        <td><i class="bi bi-check-square-fill text-primary"></i> Ada &nbsp; <i class="bi bi-square"></i> Tidak</td>
                        <td>Skema Database Inventori & Pembagian Role</td>
                    </tr>
                    <tr>
                        <td class="text-center">5</td>
                        <td>Test case dan hasil pengujian</td>
                        <td><i class="bi bi-square"></i> Ada &nbsp; <i class="bi bi-check-square-fill text-primary"></i> Tidak</td>
                        <td>Dilampirkan setelah tahap pengujian internal & UAT</td>
                    </tr>
                    <tr>
                        <td class="text-center">6</td>
                        <td>Catatan backup dan rencana rollback</td>
                        <td><i class="bi bi-check-square-fill text-primary"></i> Ada &nbsp; <i class="bi bi-square"></i> Tidak</td>
                        <td>Backup repositori & database sebelum rilis</td>
                    </tr>
                </tbody>
            </table>

            <!-- VIII. KEPUTUSAN DAN KETENTUAN SERAH TERIMA -->
            <div class="doc-section-title">VIII. KEPUTUSAN DAN KETENTUAN SERAH TERIMA</div>
            <ol class="ps-3 mb-3" style="text-align: justify;">
                <li class="mb-2">
                    Tim Perumus menyerahkan uraian kebutuhan, perubahan BEFORE/AFTER, ruang lingkup, dan kriteria penerimaan sebagaimana tercantum dalam berita acara ini.
                    <table class="table table-doc my-2">
                        <tr>
                            <td style="width: 50%;">
                                <strong>PIHAK PERTAMA</strong><br>
                                <strong>TIM PERUMUS</strong>
                                <div class="ttd-box"></div>
                                Nama : ........................................................<br>
                                Jabatan : ......................................................<br>
                                Tanda tangan : .............................................
                            </td>
                            <td style="width: 50%;">
                                <strong>PIHAK KEDUA</strong><br>
                                <strong>TIM PENGEMBANG/PELAKSANA</strong>
                                <div class="ttd-box"></div>
                                Nama : ........................................................<br>
                                Jabatan : ......................................................<br>
                                Tanda tangan : .............................................
                            </td>
                        </tr>
                    </table>
                </li>
                <li class="mb-1">Tim Pengembang/Pelaksana menerima dokumen perubahan sebagai dasar analisis teknis, estimasi, pengembangan, pengujian, dan implementasi.</li>
                <li class="mb-1">Perubahan di luar ruang lingkup atau yang berdampak material pada waktu, biaya, keamanan, maupun data harus diklarifikasi dan memperoleh persetujuan tertulis sebelum dikerjakan.</li>
                <li class="mb-1">Berita acara ini merupakan dokumen serah terima kebutuhan/perubahan, bukan bukti bahwa perubahan telah selesai diterapkan. Penyelesaian dan penerimaan hasil implementasi dituangkan dalam berita acara atau dokumen UAT tersendiri.</li>
                <li class="mb-1">Pelaksanaan ke sistem produksi dilakukan setelah persetujuan pejabat/PIC berwenang, backup yang diperlukan, rencana rollback, dan hasil pengujian dinyatakan memadai.</li>
            </ol>

            <!-- IX. CATATAN / KEPUTUSAN TAMBAHAN -->
            <div class="doc-section-title">IX. CATATAN / KEPUTUSAN TAMBAHAN</div>
            <div class="border border-secondary-subtle rounded p-3 mb-3 bg-light">
                Data statistik KPI dan riwayat transaksi pada <code>view/dashboard.php</code> saat ini menggunakan data simulasi dan wajib dihubungkan ke query database inventori pada tahap integrasi backend.
            </div>

            <p class="mb-3">Demikian berita acara ini dibuat dengan sebenarnya untuk digunakan sebagaimana mestinya.</p>

            <!-- Tanda Tangan Akhir -->
            <table class="table table-doc mb-3">
                <tr>
                    <td style="width: 50%;">
                        <strong>PIHAK PERTAMA</strong><br>
                        <strong>TIM PERUMUS</strong>
                        <div class="ttd-box"></div>
                        Nama : ........................................................<br>
                        Jabatan : ......................................................<br>
                        Tanda tangan : .............................................
                    </td>
                    <td style="width: 50%;">
                        <strong>PIHAK KEDUA</strong><br>
                        <strong>TIM PENGEMBANG/PELAKSANA</strong>
                        <div class="ttd-box"></div>
                        Nama : ........................................................<br>
                        Jabatan : ......................................................<br>
                        Tanda tangan : .............................................
                    </td>
                </tr>
            </table>

            <div class="fw-semibold mb-2">Mengetahui / Menyetujui (bila diperlukan):</div>
            <table class="table table-doc mb-0">
                <tr>
                    <td style="width: 50%;">
                        <strong>Pejabat Berwenang</strong>
                        <div class="ttd-box"></div>
                        Nama : ........................................................<br>
                        Jabatan : ......................................................<br>
                        Tanda tangan : .............................................
                    </td>
                    <td style="width: 50%;">
                        <strong>Unit Terkait</strong>
                        <div class="ttd-box"></div>
                        Nama : ........................................................<br>
                        Jabatan : ......................................................<br>
                        Tanda tangan : .............................................
                    </td>
                </tr>
            </table>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>