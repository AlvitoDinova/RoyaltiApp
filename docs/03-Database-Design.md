# Database Design

# Royalti App

---

# Document Information

| Item | Description |
|------|-------------|
| Document | Database Design |
| Project | Royalti App |
| Version | 1.0.0 |
| Database | MySQL |
| Framework | Laravel 12 |

---

# 1. Overview

Database Royalti App menggunakan MySQL sebagai Database Management System (DBMS).

Seluruh tabel dirancang mengikuti prinsip normalisasi untuk mengurangi duplikasi data, menjaga integritas relasi, serta mempermudah proses pengembangan dan pemeliharaan sistem.

Seluruh relasi menggunakan Foreign Key agar konsistensi data tetap terjaga.

---

# 2. Database Architecture

```
Composer
      │
      ├────────────┐
      │            │
      ▼            ▼

Asset Lagu      Invoice
      │
      ▼

Kontrak

      │

      ▼

Royalti
```

Composer menjadi entitas utama yang berelasi dengan beberapa modul lainnya.

---

# 3. Database Tables

Royalti App versi 1.0 terdiri dari lima tabel utama.

| No | Table | Description |
|----|--------|-------------|
| 1 | composers | Data pencipta lagu |
| 2 | assets | Data aset lagu |
| 3 | contracts | Data kontrak kerja sama |
| 4 | invoices | Data invoice pembayaran |
| 5 | royalties | Data royalti |

---

# 4. Table Detail

## 4.1 composers

Menyimpan informasi seluruh pencipta lagu.

| Field | Type | Description |
|---------|------|-------------|
| id | BIGINT | Primary Key |
| composer_code | VARCHAR | Kode Composer |
| full_name | VARCHAR | Nama Composer |
| email | VARCHAR | Email |
| phone | VARCHAR | Nomor Telepon |
| address | TEXT | Alamat |
| created_at | TIMESTAMP | Laravel Timestamp |
| updated_at | TIMESTAMP | Laravel Timestamp |

---

## 4.2 assets

Menyimpan data aset lagu.

| Field | Type | Description |
|---------|------|-------------|
| id | BIGINT | Primary Key |
| asset_code | VARCHAR | Kode Asset |
| composer_id | BIGINT | Foreign Key |
| title | VARCHAR | Judul Lagu |
| genre | VARCHAR | Genre |
| duration | TIME | Durasi Lagu |
| release_year | YEAR | Tahun Rilis |
| created_at | TIMESTAMP | Laravel Timestamp |
| updated_at | TIMESTAMP | Laravel Timestamp |

---

## 4.3 contracts

Menyimpan data kontrak.

| Field | Type | Description |
|---------|------|-------------|
| id | BIGINT | Primary Key |
| composer_id | BIGINT | Foreign Key |
| asset_id | BIGINT | Foreign Key |
| contract_number | VARCHAR | Nomor Kontrak |
| contract_date | DATE | Tanggal Kontrak |
| expired_date | DATE | Tanggal Berakhir |
| status | ENUM | Active / Expired |
| notes | TEXT | Catatan |
| created_at | TIMESTAMP | Laravel Timestamp |
| updated_at | TIMESTAMP | Laravel Timestamp |

---

## 4.4 invoices

Menyimpan data invoice.

| Field | Type | Description |
|---------|------|-------------|
| id | BIGINT | Primary Key |
| invoice_number | VARCHAR | Nomor Invoice |
| composer_id | BIGINT | Foreign Key |
| invoice_date | DATE | Tanggal Invoice |
| amount | DECIMAL | Nominal |
| status | ENUM | Draft / Paid / Unpaid |
| created_at | TIMESTAMP | Laravel Timestamp |
| updated_at | TIMESTAMP | Laravel Timestamp |

---

## 4.5 royalties

Menyimpan data royalti.

| Field | Type | Description |
|---------|------|-------------|
| id | BIGINT | Primary Key |
| composer_id | BIGINT | Foreign Key |
| asset_id | BIGINT | Foreign Key |
| music_platform | VARCHAR | Platform Musik |
| total_stream | BIGINT | Jumlah Stream |
| royalty_amount | DECIMAL | Nominal Royalti |
| payment_status | ENUM | Pending / Paid / Unpaid |
| payment_date | DATE | Tanggal Pembayaran |
| created_at | TIMESTAMP | Laravel Timestamp |
| updated_at | TIMESTAMP | Laravel Timestamp |

---

# 5. Entity Relationship

## composers

Relationship:

- hasMany Assets
- hasMany Contracts
- hasMany Invoices
- hasMany Royalties

---

## assets

Relationship:

- belongsTo Composer
- hasMany Contracts
- hasMany Royalties

---

## contracts

Relationship:

- belongsTo Composer
- belongsTo Asset

---

## invoices

Relationship:

- belongsTo Composer

---

## royalties

Relationship:

- belongsTo Composer
- belongsTo Asset

---

# 6. Cardinality

| From | To | Relation |
|------|-----|----------|
| Composer | Asset | One to Many |
| Composer | Contract | One to Many |
| Composer | Invoice | One to Many |
| Composer | Royalty | One to Many |
| Asset | Contract | One to Many |
| Asset | Royalty | One to Many |

---

# 7. Foreign Key Rules

| Table | Foreign Key | Reference |
|--------|-------------|-----------|
| assets | composer_id | composers.id |
| contracts | composer_id | composers.id |
| contracts | asset_id | assets.id |
| invoices | composer_id | composers.id |
| royalties | composer_id | composers.id |
| royalties | asset_id | assets.id |

---

# 8. Index Strategy

Index dibuat pada kolom yang sering digunakan untuk pencarian.

- composer_code
- asset_code
- invoice_number
- contract_number
- title
- full_name
- status
- payment_status

---

# 9. Data Integrity

Untuk menjaga konsistensi data:

- Primary Key menggunakan BIGINT AUTO INCREMENT.
- Seluruh Foreign Key menggunakan constraint.
- Data wajib divalidasi sebelum disimpan.
- Nomor dokumen (invoice, kontrak, kode composer, kode asset) harus unik.

---

# 10. Soft Delete Strategy

Versi 1.0 **tidak menggunakan Soft Delete**.

Data akan dihapus secara permanen setelah pengguna melakukan konfirmasi.

Pada versi berikutnya dapat dipertimbangkan implementasi Laravel SoftDeletes.

---

# 11. Migration Order

Urutan pembuatan migration:

1. composers
2. assets
3. contracts
4. invoices
5. royalties

Urutan ini mengikuti dependensi Foreign Key sehingga migration dapat dijalankan tanpa error.

---

# 12. Future Database Expansion

Versi berikutnya dapat menambahkan tabel:

- users
- roles
- permissions
- activity_logs
- notifications
- royalty_rates
- music_platforms
- report_histories

Struktur database saat ini telah dirancang agar mudah diperluas tanpa perubahan besar pada tabel utama.

---

# End of Document