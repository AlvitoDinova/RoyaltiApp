# Product Requirement Document (PRD)

# Sistem Monitoring Royalti Pencipta Karya Lagu

---

## Document Information

| Item | Description |
|------|-------------|
| Project Name | Sistem Monitoring Royalti Pencipta Karya Lagu |
| Application Name | Royalti App |
| Version | 1.0.0 |
| Document Type | Product Requirement Document (PRD) |
| Platform | Web Application |
| Development Framework | Laravel 12 |
| Programming Language | PHP 8.2+ |
| Database Management System | MySQL |
| Development Method | Agile Development |
| UI Framework | Bootstrap 5 |
| Status | Draft |
| Author | Project Development Team |
| Last Updated | July 2026 |

---

# Revision History

| Version | Date | Description |
|----------|------|-------------|
| 1.0.0 | July 2026 | Initial Product Requirement Document |

---

# 1. Project Overview

Royalti App merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses administrasi, monitoring, dan pelaporan royalti pencipta karya lagu secara terintegrasi. Sistem ini dirancang untuk menggantikan proses pengelolaan data yang masih dilakukan secara manual sehingga seluruh informasi mengenai composer, aset lagu, kontrak kerja sama, invoice, dan royalti dapat dikelola melalui satu platform.

Selain berfungsi sebagai sistem administrasi, Royalti App juga menyediakan dashboard monitoring yang menyajikan informasi operasional dan analitik secara real-time. Dashboard tersebut memberikan gambaran mengenai kondisi bisnis melalui statistik, grafik, serta informasi penting yang dapat membantu pengguna dalam mengambil keputusan secara lebih cepat.

Aplikasi dibangun menggunakan framework Laravel dengan arsitektur MVC sehingga memiliki struktur pengembangan yang rapi, mudah dipelihara, dan mudah dikembangkan pada masa mendatang.

---

# 2. Business Background

Pengelolaan royalti musik merupakan proses bisnis yang melibatkan berbagai jenis data yang saling berhubungan, mulai dari data pencipta lagu, aset musik, kontrak kerja sama, invoice pembayaran, hingga pencairan royalti.

Pada banyak organisasi, proses tersebut masih dilakukan menggunakan spreadsheet atau dokumen manual sehingga sering menimbulkan beberapa kendala, seperti:

- Kesulitan dalam mencari data.
- Terjadinya duplikasi informasi.
- Risiko kesalahan pencatatan.
- Sulit melakukan monitoring pembayaran.
- Sulit mengetahui performa aset lagu.
- Proses pelaporan yang membutuhkan waktu cukup lama.
- Tidak tersedianya dashboard monitoring yang informatif.

Royalti App dikembangkan sebagai solusi untuk mengintegrasikan seluruh proses administrasi tersebut ke dalam satu sistem informasi berbasis web yang modern, mudah digunakan, dan mampu memberikan informasi bisnis secara cepat melalui dashboard analitik.

Dengan adanya sistem ini diharapkan proses administrasi menjadi lebih efisien, data menjadi lebih terstruktur, serta proses pengambilan keputusan dapat dilakukan berdasarkan informasi yang akurat dan terkini.

---

# 3. Business Objectives

Royalti App dikembangkan untuk mencapai beberapa tujuan bisnis sebagai berikut.

## 3.1 Operational Objectives

- Mengintegrasikan seluruh data administrasi dalam satu sistem.
- Mengurangi proses pencatatan manual.
- Mempercepat proses pencarian informasi.
- Mempermudah pengelolaan data composer.
- Mempermudah pengelolaan aset lagu.
- Mempermudah pengelolaan kontrak kerja sama.
- Mempermudah pengelolaan invoice.
- Mempermudah pengelolaan data royalti.

## 3.2 Business Objectives

- Menyediakan dashboard monitoring bisnis.
- Menampilkan kondisi operasional secara real-time.
- Mempermudah proses monitoring pembayaran royalti.
- Membantu proses pengambilan keputusan melalui dashboard analitik.
- Meningkatkan efisiensi proses administrasi.

## 3.3 Technical Objectives

- Mengembangkan aplikasi berbasis web menggunakan Laravel.
- Menggunakan arsitektur MVC.
- Menggunakan database relasional MySQL.
- Menyediakan sistem yang scalable dan mudah dikembangkan.
- Membangun antarmuka modern yang responsif dan mudah digunakan.

---

# 4. Project Scope

Project Scope mendefinisikan ruang lingkup pengembangan sistem agar proses implementasi tetap terarah dan sesuai dengan tujuan bisnis.

## 4.1 In Scope

Versi 1.0 Royalti App mencakup pengembangan fitur sebagai berikut.

### Dashboard

- Dashboard Monitoring
- Dashboard Analytics
- Summary Cards
- Quick Action
- Recent Activity
- Recent Invoice
- Top Composer
- Top Lagu
- Status Pembayaran Royalti

### Composer Management

- Tambah Composer
- Ubah Composer
- Hapus Composer
- Detail Composer
- Pencarian Composer
- Pagination
- Sorting
- Filter Data

### Asset Lagu

- Tambah Asset
- Ubah Asset
- Hapus Asset
- Detail Asset
- Relasi Composer
- Pencarian Asset

### Kontrak

- Tambah Kontrak
- Ubah Kontrak
- Hapus Kontrak
- Status Kontrak
- Pencarian Kontrak

### Invoice

- Tambah Invoice
- Ubah Invoice
- Hapus Invoice
- Status Invoice
- Pencarian Invoice

### Royalti

- Tambah Data Royalti
- Ubah Data Royalti
- Hapus Data Royalti
- Monitoring Royalti
- Status Pembayaran
- Kalkulator Royalti

### Reporting

- Laporan Composer
- Laporan Asset Lagu
- Laporan Kontrak
- Laporan Invoice
- Laporan Royalti
- Export PDF
- Print Preview

### General Features

- Search
- Pagination
- Sorting
- Dashboard Analytics
- Responsive Layout

---

## 4.2 Out of Scope

Fitur berikut tidak termasuk dalam versi 1.0 dan akan dipertimbangkan pada pengembangan berikutnya.

- Multi User Management
- Login & Authentication
- Role Management
- Spotify API Integration
- YouTube Music API Integration
- Apple Music API Integration
- REST API
- Mobile Application
- Email Notification
- WhatsApp Notification
- Payment Gateway
- Cloud Storage Integration
- Artificial Intelligence Recommendation
- Audit Log Enterprise
- Multi Company Management

---

# 5. Target Users

Royalti App dikembangkan sebagai sistem informasi internal perusahaan.

Pada versi pertama, sistem hanya digunakan oleh satu jenis pengguna.

## Administrator

Administrator memiliki hak akses penuh terhadap seluruh modul aplikasi.

Administrator bertanggung jawab untuk:

- Mengelola data composer.
- Mengelola data aset lagu.
- Mengelola kontrak.
- Mengelola invoice.
- Mengelola royalti.
- Menggunakan kalkulator royalti.
- Melihat dashboard monitoring.
- Melihat dashboard analytics.
- Melakukan pencarian data.
- Mencetak laporan.

> **Catatan**
>
> Modul Login dan Role Management akan dikembangkan setelah seluruh fitur utama aplikasi selesai dibangun sehingga tidak termasuk dalam ruang lingkup pengembangan versi 1.0.

---

# 6. Product Vision

Royalti App dirancang sebagai sistem informasi modern yang menggabungkan pengelolaan data operasional dan visualisasi informasi bisnis dalam satu platform yang sederhana, cepat, dan mudah digunakan.

Fokus utama pengembangan bukan hanya menyediakan fitur CRUD, tetapi juga menghadirkan pengalaman pengguna yang lebih baik melalui dashboard analitik, navigasi yang intuitif, tampilan antarmuka yang profesional, serta proses administrasi yang efisien.

Dalam jangka panjang, Royalti App diharapkan dapat berkembang menjadi platform manajemen royalti yang scalable, sehingga mampu mendukung penambahan modul baru, integrasi dengan layanan pihak ketiga, serta implementasi fitur-fitur enterprise sesuai kebutuhan organisasi.

---

# 7. Functional Requirements

Functional Requirements mendefinisikan seluruh kebutuhan fungsional yang harus tersedia pada Royalti App versi 1.0.

## 7.1 Dashboard Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-001 | Sistem dapat menampilkan total Composer. | High |
| FR-002 | Sistem dapat menampilkan total Asset Lagu. | High |
| FR-003 | Sistem dapat menampilkan total Kontrak. | High |
| FR-004 | Sistem dapat menampilkan total Invoice. | High |
| FR-005 | Sistem dapat menampilkan total Royalti. | High |
| FR-006 | Sistem dapat menampilkan Top Composer berdasarkan total royalti. | High |
| FR-007 | Sistem dapat menampilkan Top Lagu berdasarkan jumlah stream. | High |
| FR-008 | Sistem dapat menampilkan daftar invoice terbaru. | High |
| FR-009 | Sistem dapat menampilkan status pembayaran royalti. | High |
| FR-010 | Sistem dapat menampilkan Quick Action menuju setiap modul utama. | Medium |
| FR-011 | Sistem dapat menampilkan aktivitas terbaru pada sistem. | Medium |
| FR-012 | Dashboard diperbarui secara otomatis setelah terjadi perubahan data. | Medium |

---

## 7.2 Composer Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-013 | Sistem dapat menampilkan daftar composer. | High |
| FR-014 | Sistem dapat menambahkan data composer baru. | High |
| FR-015 | Sistem dapat mengubah data composer. | High |
| FR-016 | Sistem dapat menghapus data composer. | High |
| FR-017 | Sistem dapat melihat detail composer. | High |
| FR-018 | Sistem dapat melakukan pencarian composer. | High |
| FR-019 | Sistem dapat melakukan sorting data composer. | Medium |
| FR-020 | Sistem dapat melakukan filter data composer. | Medium |
| FR-021 | Sistem dapat menampilkan pagination pada daftar composer. | Medium |

---

## 7.3 Asset Lagu Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-022 | Sistem dapat menampilkan daftar asset lagu. | High |
| FR-023 | Sistem dapat menambahkan asset lagu. | High |
| FR-024 | Sistem dapat mengubah asset lagu. | High |
| FR-025 | Sistem dapat menghapus asset lagu. | High |
| FR-026 | Sistem dapat melihat detail asset lagu. | High |
| FR-027 | Sistem dapat menghubungkan asset lagu dengan composer. | High |
| FR-028 | Sistem dapat melakukan pencarian asset lagu. | High |
| FR-029 | Sistem dapat melakukan sorting asset lagu. | Medium |
| FR-030 | Sistem dapat melakukan filter asset lagu. | Medium |
| FR-031 | Sistem dapat menampilkan pagination asset lagu. | Medium |

---

## 7.4 Contract Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-032 | Sistem dapat menampilkan daftar kontrak. | High |
| FR-033 | Sistem dapat menambahkan kontrak baru. | High |
| FR-034 | Sistem dapat mengubah kontrak. | High |
| FR-035 | Sistem dapat menghapus kontrak. | High |
| FR-036 | Sistem dapat melihat detail kontrak. | High |
| FR-037 | Sistem dapat menghubungkan kontrak dengan composer. | High |
| FR-038 | Sistem dapat menghubungkan kontrak dengan asset lagu. | High |
| FR-039 | Sistem dapat menyimpan status kontrak. | High |
| FR-040 | Sistem dapat melakukan pencarian kontrak. | High |
| FR-041 | Sistem dapat melakukan filter kontrak berdasarkan status. | Medium |
| FR-042 | Sistem dapat menampilkan pagination kontrak. | Medium |

---

## 7.5 Invoice Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-043 | Sistem dapat menampilkan daftar invoice. | High |
| FR-044 | Sistem dapat menambahkan invoice baru. | High |
| FR-045 | Sistem dapat mengubah data invoice. | High |
| FR-046 | Sistem dapat menghapus invoice. | High |
| FR-047 | Sistem dapat melihat detail invoice. | High |
| FR-048 | Sistem dapat menghubungkan invoice dengan composer. | High |
| FR-049 | Sistem dapat menyimpan nomor invoice secara unik. | High |
| FR-050 | Sistem dapat menyimpan nominal invoice. | High |
| FR-051 | Sistem dapat menyimpan status invoice. | High |
| FR-052 | Sistem dapat melakukan pencarian invoice. | High |
| FR-053 | Sistem dapat melakukan filter invoice berdasarkan status. | Medium |
| FR-054 | Sistem dapat menampilkan pagination invoice. | Medium |

---

## 7.6 Royalty Module

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-055 | Sistem dapat menampilkan daftar royalti. | High |
| FR-056 | Sistem dapat menambahkan data royalti. | High |
| FR-057 | Sistem dapat mengubah data royalti. | High |
| FR-058 | Sistem dapat menghapus data royalti. | High |
| FR-059 | Sistem dapat melihat detail royalti. | High |
| FR-060 | Sistem dapat menghubungkan royalti dengan composer. | High |
| FR-061 | Sistem dapat menghubungkan royalti dengan asset lagu. | High |
| FR-062 | Sistem dapat menyimpan platform musik. | High |
| FR-063 | Sistem dapat menyimpan jumlah stream. | High |
| FR-064 | Sistem dapat menyimpan nominal royalti. | High |
| FR-065 | Sistem dapat menyimpan status pembayaran royalti. | High |
| FR-066 | Sistem dapat melakukan pencarian data royalti. | High |
| FR-067 | Sistem dapat melakukan filter status pembayaran. | Medium |
| FR-068 | Sistem dapat menampilkan pagination data royalti. | Medium |

---

## 8. Royalty Calculator

Royalty Calculator merupakan fitur simulasi yang digunakan untuk memperkirakan besaran royalti sebelum data disimpan ke dalam sistem.

Fitur ini bertujuan membantu administrator dalam melakukan estimasi nominal royalti berdasarkan parameter tertentu.

### Functional Requirements

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-069 | Sistem menyediakan halaman Royalty Calculator. | High |
| FR-070 | Pengguna dapat memilih platform musik. | High |
| FR-071 | Pengguna dapat memasukkan jumlah stream. | High |
| FR-072 | Sistem menghitung estimasi royalti secara otomatis. | High |
| FR-073 | Sistem menampilkan hasil simulasi tanpa menyimpan data. | High |
| FR-074 | Pengguna dapat mengulang simulasi tanpa me-refresh halaman. | Medium |

---

## 9. Reporting System

Royalti App menyediakan fasilitas pelaporan untuk membantu proses administrasi dan dokumentasi data operasional.

Setiap laporan dapat dicetak dan diekspor ke dalam format PDF.

### Functional Requirements

| ID | Functional Requirement | Priority |
|----|------------------------|----------|
| FR-075 | Sistem dapat menghasilkan Laporan Composer. | High |
| FR-076 | Sistem dapat menghasilkan Laporan Asset Lagu. | High |
| FR-077 | Sistem dapat menghasilkan Laporan Kontrak. | High |
| FR-078 | Sistem dapat menghasilkan Laporan Invoice. | High |
| FR-079 | Sistem dapat menghasilkan Laporan Royalti. | High |
| FR-080 | Sistem dapat melakukan Print Preview sebelum dicetak. | Medium |
| FR-081 | Sistem dapat menampilkan tanggal cetak otomatis. | Medium |
| FR-082 | Sistem dapat menampilkan identitas administrator pada laporan. | Medium |
| FR-083 | Sistem dapat mengekspor laporan ke format PDF. | High |

---

# 10. Non Functional Requirements

## 10.1 Performance

- Sistem mampu memuat halaman utama dalam waktu kurang dari 3 detik pada jaringan lokal.
- Sistem mampu menangani minimal 10 pengguna aktif secara bersamaan pada pengembangan berikutnya.
- Proses pencarian data harus berlangsung secara cepat dan responsif.

---

## 10.2 Security

- Seluruh input divalidasi sebelum disimpan ke database.
- Sistem menggunakan proteksi CSRF bawaan Laravel.
- Query database menggunakan Eloquent ORM untuk meminimalkan risiko SQL Injection.
- Validasi sisi server diterapkan pada seluruh proses Create dan Update.

---

## 10.3 Reliability

- Sistem mampu menyimpan data secara konsisten.
- Relasi antar tabel dijaga menggunakan Foreign Key.
- Penghapusan data memperhatikan integritas relasi.

---

## 10.4 Usability

- Antarmuka dibuat sederhana, modern, dan mudah dipahami.
- Navigasi antar modul dibuat konsisten.
- Seluruh halaman menggunakan desain yang seragam.
- Warna aplikasi mengacu pada Design System Royalti App.

---

## 10.5 Compatibility

Royalti App dapat dijalankan menggunakan browser modern seperti:

- Google Chrome
- Microsoft Edge
- Mozilla Firefox
- Safari

---

## 10.6 Maintainability

- Sistem dikembangkan menggunakan arsitektur MVC Laravel.
- Struktur kode mengikuti PSR-12 Coding Standard.
- Dokumentasi proyek disimpan pada folder `/docs`.
- Seluruh modul dikembangkan secara modular agar mudah dipelihara dan dikembangkan.

---

# 11. Navigation Structure

Royalti App menggunakan struktur navigasi berbasis sidebar untuk mempermudah pengguna berpindah antar modul.

```
Dashboard
│
├── Composer
│
├── Asset Lagu
│
├── Kontrak
│
├── Invoice
│
├── Royalti
│
├── Royalty Calculator
│
└── Laporan
      ├── Laporan Composer
      ├── Laporan Asset Lagu
      ├── Laporan Kontrak
      ├── Laporan Invoice
      └── Laporan Royalti
```

Setiap halaman memiliki breadcrumb untuk menunjukkan posisi pengguna di dalam aplikasi.

---

# 12. User Flow

## Dashboard

```
Dashboard

↓

Melihat Ringkasan Data

↓

Memilih Quick Action

↓

Masuk ke Modul
```

---

## Composer

```
Daftar Composer

↓

Tambah / Edit / Hapus

↓

Data Composer Tersimpan

↓

Dashboard Terupdate
```

---

## Asset Lagu

```
Daftar Asset

↓

Tambah Asset

↓

Pilih Composer

↓

Data Asset Tersimpan
```

---

## Kontrak

```
Daftar Kontrak

↓

Tambah Kontrak

↓

Pilih Composer

↓

Pilih Asset

↓

Simpan Kontrak
```

---

## Invoice

```
Daftar Invoice

↓

Tambah Invoice

↓

Pilih Composer

↓

Isi Nominal

↓

Simpan Invoice
```

---

## Royalti

```
Daftar Royalti

↓

Tambah Data

↓

Pilih Asset

↓

Pilih Composer

↓

Input Stream

↓

Hitung Royalti

↓

Simpan Data
```

---

## Reporting

```
Pilih Jenis Laporan

↓

Filter Data

↓

Preview

↓

Cetak PDF
```

---

# 13. UI & UX Guidelines

Royalti App mengutamakan tampilan antarmuka yang modern, sederhana, dan profesional dengan fokus pada kemudahan penggunaan.

## Design Principles

- Clean Interface
- Minimalist Design
- Modern Dashboard
- Responsive Layout
- Consistent Navigation
- User Friendly
- Readable Typography

---

## Color Palette

Aplikasi menggunakan kombinasi warna utama sebagai berikut.

| Element | Color |
|----------|---------|
| Primary | Dark Green |
| Secondary | White |
| Accent | Lime Green |
| Background | Light Gray |
| Success | Green |
| Warning | Yellow |
| Danger | Red |

Seluruh halaman harus mengikuti Design System agar memiliki tampilan yang konsisten.

---

## Dashboard Components

Dashboard minimal terdiri dari:

- Summary Cards
- Dashboard Analytics
- Quick Action
- Recent Activity
- Recent Invoice
- Top Composer
- Top Lagu
- Status Pembayaran

---

## Table Guidelines

Seluruh tabel pada sistem memiliki komponen berikut:

- Search
- Sorting
- Pagination
- Filter
- Action Button
- Empty State

---

## Form Guidelines

Seluruh form menggunakan:

- Required Field Indicator
- Client Validation
- Server Validation
- Success Message
- Error Message

---

# 14. Technical Overview

Royalti App dikembangkan menggunakan arsitektur MVC (Model View Controller) dengan framework Laravel.

## Technology Stack

| Component | Technology |
|-----------|------------|
| Backend | Laravel 12 |
| Language | PHP 8.2+ |
| Frontend | Blade Template |
| CSS Framework | Bootstrap 5 |
| JavaScript | Vanilla JavaScript |
| Database | MySQL |
| ORM | Eloquent ORM |

---

## Architecture

```
Presentation Layer
        │
        ▼
Controller Layer
        │
        ▼
Business Logic
        │
        ▼
Model Layer
        │
        ▼
Database
```

Seluruh proses bisnis dilakukan pada Controller dan Model menggunakan Eloquent ORM sesuai dengan standar Laravel.

---

# 15. Future Enhancements

Fitur berikut direncanakan untuk versi berikutnya.

## Version 2.0

- Authentication
- Multi User
- Role Management
- Dashboard Notification
- Activity Log
- Excel Export
- Dark Mode
- Advanced Search

---

## Version 3.0

- Spotify API Integration
- YouTube Music API
- Apple Music API
- REST API
- Mobile Application
- Cloud Storage
- Email Notification
- WhatsApp Notification

---

## Version 4.0

- AI Recommendation
- Royalty Prediction
- Business Intelligence Dashboard
- Machine Learning Analytics
- Multi Company Management

---

# 16. Success Criteria

Royalti App dinyatakan berhasil apabila memenuhi kriteria berikut.

## Functional Success

- Seluruh modul CRUD berjalan dengan baik.
- Dashboard menampilkan informasi secara akurat.
- Laporan dapat dicetak tanpa kesalahan.
- Royalty Calculator menghasilkan simulasi yang benar.
- Seluruh relasi database berjalan dengan baik.

---

## Technical Success

- Tidak terdapat error pada proses Create, Read, Update, Delete.
- Seluruh halaman dapat diakses dengan baik.
- Struktur kode mengikuti standar Laravel.
- Database memiliki integritas relasi yang baik.

---

## User Experience Success

- Antarmuka mudah dipahami.
- Navigasi mudah digunakan.
- Dashboard informatif.
- Waktu pencarian data cepat.
- Sistem mudah dipelajari oleh pengguna baru.

---

# 17. Appendix

## Glossary

| Term | Description |
|------|-------------|
| Composer | Pencipta lagu yang terdaftar pada sistem. |
| Asset Lagu | Data karya musik yang dimiliki atau dikelola. |
| Kontrak | Dokumen kerja sama antara pihak terkait. |
| Invoice | Dokumen tagihan pembayaran. |
| Royalti | Pendapatan yang diperoleh dari pemanfaatan karya musik. |
| Dashboard | Halaman utama yang menampilkan ringkasan informasi sistem. |
| Royalty Calculator | Fitur simulasi perhitungan estimasi royalti. |

---

# Approval

Dokumen Product Requirement Document ini menjadi acuan utama dalam proses pengembangan Royalti App versi 1.0.

Seluruh perubahan kebutuhan sistem setelah dokumen ini disetujui harus dicatat pada revisi dokumen agar dokumentasi tetap konsisten selama proses pengembangan.

---

**End of Document**