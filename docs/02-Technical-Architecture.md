# Technical Architecture

# Royalti App

---

# Document Information

| Item | Description |
|------|-------------|
| Document | Technical Architecture |
| Project | Royalti App |
| Version | 1.0.0 |
| Framework | Laravel 12 |
| Last Update | July 2026 |

---

# 1. Architecture Overview

Royalti App dibangun menggunakan framework Laravel dengan pola arsitektur **Model-View-Controller (MVC)**.

Arsitektur ini dipilih karena memiliki struktur yang jelas, mudah dipelihara, serta mendukung pengembangan fitur secara modular.

Setiap modul dikembangkan secara independen sehingga mudah diperluas pada versi berikutnya tanpa mengganggu modul lainnya.

---

# 2. Technology Stack

## Backend

- Laravel 12
- PHP 8.2+

## Frontend

- Blade Template Engine
- Bootstrap 5
- Vanilla JavaScript

## Database

- MySQL

## Development

- Composer
- Git
- GitHub
- XAMPP
- AntiGravity IDE

---

# 3. System Architecture

```

Browser

↓

Route

↓

Middleware

↓

Controller

↓

Model (Eloquent ORM)

↓

Database

↓

Controller

↓

Blade View

↓

Browser

```

Seluruh proses bisnis mengikuti alur request–response Laravel.

---

# 4. Project Structure

```

app/
│
├── Http/
│ ├── Controllers/
│ ├── Middleware/
│ └── Requests/
│
├── Models/
│
├── Services/
│
├── Helpers/
│
└── Providers/

database/
│
├── migrations/
├── seeders/
└── factories/

resources/
│
├── views/
│ ├── dashboard/
│ ├── composer/
│ ├── assets/
│ ├── contracts/
│ ├── invoices/
│ ├── royalties/
│ ├── reports/
│ └── layouts/
│
└── css/

routes/
│
├── web.php
└── api.php

public/

docs/

```

---

# 5. Module Architecture

Setiap modul memiliki struktur yang sama agar konsisten.

Contoh:

```

Composer

├── ComposerController

├── Composer Model

├── composer/

│ ├── index.blade.php

│ ├── create.blade.php

│ ├── edit.blade.php

│ └── show.blade.php

└── Migration

```

Struktur ini juga diterapkan pada:

- Asset Lagu
- Kontrak
- Invoice
- Royalti

---

# 6. MVC Responsibilities

## Model

Model bertanggung jawab terhadap:

- Relasi database
- Query menggunakan Eloquent
- Accessor
- Mutator

Model tidak boleh berisi kode tampilan.

---

## Controller

Controller bertanggung jawab terhadap:

- Validasi Request
- Business Logic sederhana
- CRUD
- Mengirim data ke View

Controller tidak boleh berisi HTML.

---

## View

View hanya bertugas menampilkan data.

Blade tidak boleh berisi query database secara langsung.

Seluruh data harus dikirim dari Controller.

---

# 7. Routing Convention

Semua routing menggunakan Resource Route apabila memungkinkan.

Contoh:

```php
Route::resource('composers', ComposerController::class);
Route::resource('assets', AssetController::class);
Route::resource('contracts', ContractController::class);
Route::resource('invoices', InvoiceController::class);
Route::resource('royalties', RoyaltyController::class);
```

Routing custom digunakan hanya jika benar-benar diperlukan.

---

# 8. Controller Convention

Penamaan controller mengikuti standar Laravel.

```
ComposerController
AssetController
ContractController
InvoiceController
RoyaltyController
DashboardController
ReportController
```

Setiap Controller minimal memiliki method:

```
index()

create()

store()

show()

edit()

update()

destroy()
```

---

# 9. Model Convention

Setiap tabel memiliki satu Model.

Contoh:

```
Composer

Asset

Contract

Invoice

Royalty
```

Relasi menggunakan Eloquent Relationship.

Contoh:

```
Composer

hasMany(Asset)

hasMany(Invoice)

hasMany(Royalty)

Asset

belongsTo(Composer)
```

---

# 10. Blade Convention

Semua halaman menggunakan layout utama.

```
resources/views/layouts/app.blade.php
```

Setiap halaman menggunakan:

```
@extends()

@section()

@include()

@yield()
```

Tidak diperbolehkan menyalin layout secara berulang.

---

# 11. UI Component Structure

Komponen utama:

- Sidebar
- Top Navbar
- Content Area
- Breadcrumb
- Card
- Table
- Form
- Modal
- Footer

Komponen dibuat reusable.

---

# 12. Error Handling

Seluruh proses Create, Update, Delete harus menggunakan:

- Validation
- Success Message
- Error Message
- Exception Handling

Tidak boleh menampilkan error bawaan Laravel kepada pengguna.

---

# 13. Logging Strategy

Error aplikasi dicatat menggunakan Laravel Log.

Logging digunakan untuk:

- Error
- Exception
- Failed Validation

---

# 14. Security Principles

- Menggunakan CSRF Protection.
- Menggunakan Mass Assignment Protection.
- Menggunakan Eloquent ORM.
- Validasi seluruh input.
- Tidak mempercayai input pengguna.

---

# 15. Performance Principles

Seluruh query menggunakan Eloquent.

Gunakan eager loading (`with()`) apabila menggunakan relasi.

Hindari query berulang (N+1 Query).

Pagination digunakan pada seluruh tabel.

---

# 16. Code Quality Standards

Kode harus memenuhi prinsip berikut.

- Clean Code
- Readable
- Reusable
- Maintainable
- Modular
- DRY (Don't Repeat Yourself)
- KISS (Keep It Simple, Stupid)

---

# 17. Naming Convention

## Table

Menggunakan bentuk plural.

```
composers

assets

contracts

invoices

royalties
```

---

## Model

Menggunakan PascalCase.

```
Composer

Asset

Contract

Invoice

Royalty
```

---

## Controller

```
ComposerController

AssetController

InvoiceController
```

---

## View

Menggunakan huruf kecil.

```
index.blade.php

create.blade.php

edit.blade.php

show.blade.php
```

---

# 18. Future Architecture

Versi berikutnya dapat ditambahkan:

- Authentication
- Authorization
- Service Layer
- Repository Pattern
- REST API
- Queue
- Scheduler
- Notification
- Cache
- Redis

Arsitektur saat ini telah disiapkan agar mudah mendukung pengembangan tersebut tanpa perubahan struktur yang signifikan.

---

# End of Document