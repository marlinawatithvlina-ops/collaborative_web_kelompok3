-- Rollback Migration 001 (gunakan hanya pada database pengujian)
-- Urutan harus dimulai dari tabel yang memiliki foreign key.

DROP VIEW IF EXISTS view_barang_stok_minimum;
DROP TABLE IF EXISTS transaksi_stok;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS login;
DROP TABLE IF EXISTS users;
