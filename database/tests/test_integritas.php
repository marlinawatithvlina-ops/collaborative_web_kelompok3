<?php
require_once __DIR__ . '/../../config/database.php';

function checkTrue(mysqli $conn, bool $condition, string $name): void {
    echo ($condition ? 'PASS' : 'FAIL') . ' - ' . $name . PHP_EOL;
    if (!$condition) {
        fwrite(STDERR, mysqli_error($conn) . PHP_EOL);
    }
}

mysqli_report(MYSQLI_REPORT_OFF);

$result = mysqli_query($conn, 'SELECT COUNT(*) AS jumlah FROM barang WHERE nama_barang LIKE "%barang-yang-tidak-ada%"');
$searchCount = (int) mysqli_fetch_assoc($result)['jumlah'];
checkTrue($conn, $searchCount === 0, 'Pencarian barang tidak ditemukan mengembalikan nol');

mysqli_begin_transaction($conn);

try {
    $result = mysqli_query($conn, 'INSERT INTO kategori(nama_kategori,keterangan) VALUES("Kategori Test Rollback","Test")');
    checkTrue($conn, (bool) $result, 'Migration/rollback test dapat membuat data sementara');

    $kategoriId = mysqli_insert_id($conn);
    $first = mysqli_query($conn, 'INSERT INTO barang(kode_barang,nama_barang,kategori_id,satuan,stok_saat_ini,stok_minimum) VALUES("TEST-AUTO","Barang Test","' . $kategoriId . '","Unit",5,1)');
    checkTrue($conn, (bool) $first, 'Barang test berhasil dibuat');

    $duplicate = mysqli_query($conn, 'INSERT INTO barang(kode_barang,nama_barang,kategori_id,satuan,stok_saat_ini) VALUES("TEST-AUTO","Duplikat","' . $kategoriId . '","Unit",5)');
    checkTrue($conn, !$duplicate, 'Kode barang duplikat ditolak');

    $invalidFk = mysqli_query($conn, 'INSERT INTO barang(kode_barang,nama_barang,kategori_id,satuan,stok_saat_ini) VALUES("TEST-FK","Barang FK",999999,"Unit",5)');
    checkTrue($conn, !$invalidFk, 'Foreign key kategori yang tidak valid ditolak');

    mysqli_rollback($conn);
    $checkRollback = mysqli_query($conn, 'SELECT COUNT(*) AS jumlah FROM kategori WHERE nama_kategori="Kategori Test Rollback"');
    $rollbackCount = (int) mysqli_fetch_assoc($checkRollback)['jumlah'];
    checkTrue($conn, $rollbackCount === 0, 'Rollback menghapus semua data pengujian');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    checkTrue($conn, false, 'Pengujian transaksi: ' . $error->getMessage());
}

$result = mysqli_query($conn, 'SELECT 1 FROM view_barang_stok_minimum LIMIT 1');
checkTrue($conn, (bool) $result, 'View status stok minimum tersedia');
