-- Migration 002: tambah batas minimum dan view peringatan stok

SET @stok_minimum_exists = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'barang'
    AND COLUMN_NAME = 'stok_minimum'
);

SET @sql = IF(@stok_minimum_exists = 0,
  'ALTER TABLE barang ADD COLUMN stok_minimum INT NOT NULL DEFAULT 0 AFTER stok_saat_ini',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

CREATE OR REPLACE VIEW view_barang_stok_minimum AS
SELECT
  b.id,
  b.kode_barang,
  b.nama_barang,
  k.nama_kategori,
  b.satuan,
  b.stok_saat_ini,
  b.stok_minimum,
  CASE
    WHEN b.stok_saat_ini = 0 THEN 'Habis'
    WHEN b.stok_saat_ini <= b.stok_minimum THEN 'Stok minimum'
    ELSE 'Aman'
  END AS status_stok
FROM barang b
JOIN kategori k ON k.id = b.kategori_id;
