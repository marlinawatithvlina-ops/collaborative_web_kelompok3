# ERD Sistem Inventori

```mermaid
erDiagram
    USERS ||--o{ TRANSAKSI_STOK : mencatat
    KATEGORI ||--o{ BARANG : mengelompokkan
    BARANG ||--o{ TRANSAKSI_STOK : memiliki

    USERS {
        int id PK
        varchar nama_lengkap
        varchar username UK
        varchar password_hash
        enum role
        timestamp created_at
    }

    LOGIN {
        int id PK
        varchar email UK
        varchar password
    }

    KATEGORI {
        int id PK
        varchar nama_kategori UK
        text keterangan
    }

    BARANG {
        int id PK
        varchar kode_barang UK
        varchar nama_barang
        int kategori_id FK
        varchar satuan
        int stok_saat_ini
        int stok_minimum
        timestamp updated_at
    }

    TRANSAKSI_STOK {
        int id PK
        int barang_id FK
        int user_id FK
        enum jenis_transaksi
        int jumlah
        text catatan
        datetime tanggal_transaksi
    }
```

## Aturan relasi
- Satu kategori dapat memiliki banyak barang.
- Satu barang dapat memiliki banyak transaksi.
- Satu pengguna dapat mencatat banyak transaksi.
- Penghapusan kategori/barang dibatasi untuk menjaga riwayat transaksi.
- `kode_barang` bersifat unik.
