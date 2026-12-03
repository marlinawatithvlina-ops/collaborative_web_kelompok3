SELECT 
    b.id,
    b.kode_barang,
    b.nama_barang,
    k.nama_kategori,
    b.satuan,
    b.stok_saat_ini,
    COALESCE(SUM(CASE WHEN t.jenis_transaksi = 'penerimaan' THEN t.jumlah ELSE 0 END), 0) AS total_penerimaan,
    COALESCE(SUM(CASE WHEN t.jenis_transaksi = 'pengeluaran' THEN t.jumlah ELSE 0 END), 0) AS total_pengeluaran,
    COALESCE(SUM(CASE WHEN t.jenis_transaksi = 'penyesuaian' THEN t.jumlah ELSE 0 END), 0) AS total_penyesuaian,
    b.updated_at
FROM barang b
JOIN kategori k ON b.kategori_id = k.id
LEFT JOIN transaksi_stok t ON b.id = t.barang_id
GROUP BY b.id, b.kode_barang, b.nama_barang, k.nama_kategori, b.satuan, b.stok_saat_ini, b.updated_at
ORDER BY b.kode_barang ASC;