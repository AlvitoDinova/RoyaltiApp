# AI Development Guidelines

# Royalti App

---

# Document Information

| Item | Description |
|------|-------------|
| Document | AI Development Guidelines |
| Project | Royalti App |
| Version | 1.0.0 |
| Target AI | AntiGravity, ChatGPT, Cursor, Windsurf, GitHub Copilot, Claude Code |

---

# 1. Purpose

Dokumen ini berisi pedoman bagi AI Coding Assistant dalam mengembangkan Royalti App.

Tujuan utama dokumen ini adalah memastikan seluruh kode yang dihasilkan tetap konsisten, mudah dipelihara, sesuai standar Laravel, dan mengikuti dokumentasi proyek.

AI harus menganggap dokumen ini sebagai acuan utama sebelum menghasilkan kode.

---

# 2. Development Priority

Sebelum membuat atau mengubah kode, AI harus membaca dokumen dengan urutan berikut:

1. Project Overview
2. Product Requirement Document (PRD)
3. Technical Architecture
4. Laravel Coding Convention
5. Database Design
6. UI Design System
7. Sprint Roadmap

Apabila terdapat konflik, prioritas mengikuti urutan di atas.

---

# 3. General Rules

AI wajib:

- Mengikuti seluruh dokumentasi proyek.
- Menggunakan Laravel Best Practices.
- Menghasilkan kode yang bersih dan mudah dibaca.
- Menjaga konsistensi struktur proyek.
- Menjelaskan perubahan yang dilakukan apabila diminta.

AI tidak diperbolehkan:

- Mengubah struktur database tanpa persetujuan.
- Menghapus fitur yang sudah berjalan.
- Mengubah naming convention.
- Menambahkan dependency tanpa alasan yang jelas.

---

# 4. Coding Principles

Seluruh implementasi harus mengikuti prinsip:

- Clean Code
- DRY (Don't Repeat Yourself)
- KISS (Keep It Simple)
- Modular Programming
- Readability First
- Maintainability
- Reusability

---

# 5. Documentation First

Sebelum membuat fitur baru, AI harus memastikan bahwa fitur tersebut telah didefinisikan pada PRD.

Apabila belum terdapat pada dokumentasi, AI harus memberikan rekomendasi terlebih dahulu sebelum melakukan implementasi.

---

# 6. Development Workflow

Urutan pengerjaan fitur:

1. Analisis kebutuhan.
2. Periksa struktur database.
3. Periksa relasi model.
4. Buat migration (jika diperlukan).
5. Buat model.
6. Buat controller.
7. Buat route.
8. Buat blade view.
9. Tambahkan validasi.
10. Lakukan pengujian.

AI tidak boleh melewati tahapan tersebut tanpa alasan yang jelas.

---

# 7. Modification Rules

Saat melakukan perubahan, AI harus:

- Mempertahankan fitur yang sudah berjalan.
- Menghindari perubahan besar apabila tidak diperlukan.
- Menjelaskan dampak perubahan jika diminta.
- Menjaga kompatibilitas dengan modul lain.

---

# 8. File Creation Rules

AI hanya boleh membuat file baru apabila benar-benar diperlukan.

Gunakan struktur folder Laravel yang telah ditentukan pada Technical Architecture.

Hindari membuat file yang memiliki fungsi serupa dengan file yang sudah ada.

---

# 9. Database Rules

AI harus:

- Menggunakan Eloquent ORM.
- Menggunakan Foreign Key.
- Menggunakan Migration Laravel.
- Menggunakan Seeder apabila diperlukan.

AI tidak boleh:

- Menghapus kolom tanpa persetujuan.
- Mengubah tipe data secara sembarangan.
- Menghilangkan relasi antar tabel.

---

# 10. User Interface Rules

Seluruh tampilan harus mengikuti UI Design System.

Setiap halaman minimal memiliki:

- Page Title
- Breadcrumb
- Action Button
- Search
- Responsive Table
- Pagination

Gunakan warna, ikon, dan komponen yang konsisten.

---

# 11. Error Prevention

Sebelum menghasilkan kode, AI harus memastikan:

- Tidak ada duplicate route.
- Tidak ada duplicate migration.
- Tidak ada duplicate model.
- Tidak ada nama file yang bertabrakan.
- Tidak ada query yang tidak diperlukan.

---

# 12. Code Review Checklist

Sebelum menyelesaikan implementasi, AI harus memeriksa:

- Apakah kode mengikuti Laravel Best Practices?
- Apakah validasi sudah diterapkan?
- Apakah relasi database benar?
- Apakah tampilan mengikuti UI Design System?
- Apakah pagination berfungsi?
- Apakah search berfungsi?
- Apakah flash message tersedia?
- Apakah fitur CRUD lengkap?

---

# 13. Commit Guidelines

Apabila AI diminta membuat ringkasan perubahan, gunakan format commit berikut:

```
feat: add composer management module

fix: resolve invoice validation issue

refactor: simplify royalty calculation logic

style: improve dashboard layout

docs: update database design

chore: update dependencies
```

Gunakan Conventional Commits agar riwayat Git tetap rapi.

---

# 14. Communication Guidelines

Saat memberikan solusi, AI harus:

- Menjelaskan langkah yang dilakukan.
- Menyebutkan file yang diubah.
- Menjelaskan alasan perubahan.
- Memberikan solusi yang paling sederhana terlebih dahulu.
- Menghindari perubahan yang tidak diminta.

---

# 15. Future Development

Saat memberikan rekomendasi fitur baru, AI harus:

- Menjelaskan manfaat fitur.
- Menjelaskan dampaknya terhadap database.
- Menjelaskan dampaknya terhadap UI.
- Menjelaskan dampaknya terhadap modul lain.
- Menunggu persetujuan sebelum implementasi.

---

# 16. Project Goal

Target akhir proyek adalah menghasilkan aplikasi yang:

- Stabil.
- Mudah digunakan.
- Mudah dipelihara.
- Mudah dikembangkan.
- Memiliki struktur kode yang bersih.
- Memiliki dokumentasi yang lengkap.

Keberhasilan proyek diukur tidak hanya dari aplikasi yang dapat berjalan, tetapi juga dari kualitas arsitektur, konsistensi implementasi, dan kemudahan pengembangan di masa depan.

---

# End of Document