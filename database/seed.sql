-- Seed data contoh. Tidak boleh berisi kredensial produksi.

INSERT IGNORE INTO users (nama_lengkap, username, password_hash, role) VALUES
('Administrator Inventori', 'admin', '$2y$10$replace_with_real_password_hash', 'admin'),
('Petugas Gudang', 'petugas', '$2y$10$replace_with_real_password_hash', 'petugas'),
('Manajer Inventori', 'manajer', '$2y$10$replace_with_real_password_hash', 'manajer');

INSERT IGNORE INTO kategori (nama_kategori, keterangan) VALUES
('Elektronik', 'Perangkat elektronik'),
('ATK', 'Alat tulis kantor'),
('Aksesoris', 'Aksesoris komputer dan kantor');

INSERT IGNORE INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
SELECT 'ELK-001', 'Laptop Lenovo ThinkPad', id, 'Unit', 15, 5 FROM kategori WHERE nama_kategori='Elektronik';

INSERT IGNORE INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
SELECT 'ATK-001', 'Kertas A4 80gsm', id, 'Rim', 20, 10 FROM kategori WHERE nama_kategori='ATK';
