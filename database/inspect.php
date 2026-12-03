<?php
require_once __DIR__ . '/../config/database.php';
foreach (['barang','transaksi_stok','kategori','users','login'] as $table) {
    echo "TABLE $table" . PHP_EOL;
    $result = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . '|' . $row['Type'] . PHP_EOL;
    }
}
