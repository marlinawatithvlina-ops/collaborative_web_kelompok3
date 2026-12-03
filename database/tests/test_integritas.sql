-- Pengujian integritas dan transaksi inventori
-- Jalankan pada database pengujian, bukan database produksi.

START TRANSACTION;

-- Harus gagal: kode barang duplikat
INSERT INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
VALUES ('TEST-DUPLICATE', 'Barang Uji', 1, 'Unit', 5, 1);
INSERT INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
VALUES ('TEST-DUPLICATE', 'Barang Uji Duplikat', 1, 'Unit', 5, 1);

-- Harus gagal: foreign key kategori tidak ada
INSERT INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini)
VALUES ('TEST-FK', 'Barang FK Salah', 999999, 'Unit', 5);

-- Harus gagal: jumlah transaksi nol
INSERT INTO transaksi_stok (barang_id, jenis_transaksi, jumlah)
VALUES (1, 'penerimaan', 0);

ROLLBACK;

-- Pengujian pencarian kosong harus mengembalikan nol baris
SELECT * FROM barang WHERE nama_barang LIKE '%barang-tidak-ada%';

-- Pengujian stok minimum
SELECT * FROM view_barang_stok_minimum
WHERE status_stok IN ('Habis', 'Stok minimum');
