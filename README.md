# FOGENZY Fashion Store

Laravel 12 + Bootstrap 5 e-commerce platform dengan desain premium fashion brand.

---

## Stack
- **Laravel 12**
- **Laravel Breeze** (Authentication)
- **Bootstrap 5** (UI)
- **MySQL / SQLite**
- **Eloquent ORM**

---

## Cara Instalasi (Step-by-Step)

### 1. Buat Project Laravel
```bash
composer create-project laravel/laravel noirve-store
cd noirve-store
```

### 2. Install Laravel Breeze
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

### 3. Copy semua file dari package ini ke root project

Salin semua file sesuai struktur folder yang ada di package ini.

### 4. Setup Database
Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=noirve_store
DB_USERNAME=root
DB_PASSWORD=
```

Atau gunakan SQLite (mudah untuk development):
```
DB_CONNECTION=sqlite
# hapus baris DB_* lainnya
```
Lalu jalankan: `touch database/database.sqlite`

### 5. Jalankan Migration & Seeder
```bash
php artisan migrate:fresh --seed
```

### 6. Link Storage
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Buka: **http://localhost:8000**

---

## Akun Default

| Role  | Email               | Password |
|-------|---------------------|----------|
| Admin | admin@noirve.com    | password |
| User  | user@noirve.com     | password |

---

## Fitur

### Customer
- Register / Login / Logout
- Browse produk dengan filter kategori
- Halaman detail produk
- Tambah ke keranjang (add, remove, update qty)
- Checkout dengan form alamat & metode pembayaran
- Riwayat order

### Admin (`/admin`)
- Dashboard dengan stats
- CRUD Produk (dengan gambar)
- CRUD Kategori
- Manajemen Order & update status

---

## Struktur Database

```
users           → id, name, email, password, role (user/admin)
categories      → id, name, slug
products        → id, category_id, name, slug, description, price, stock, image
carts           → id, user_id, product_id, quantity
orders          → id, user_id, total, status, address, phone, payment_method, notes
order_items     → id, order_id, product_id, quantity, price
```

---

## Struktur Folder Penting

```
app/Http/Controllers/
├── ProductController.php       ← list & detail produk
├── CartController.php          ← keranjang belanja
├── CheckoutController.php      ← proses checkout
├── OrderController.php         ← riwayat order user
└── Admin/
    ├── DashboardController.php
    ├── ProductController.php
    ├── CategoryController.php
    └── OrderController.php

resources/views/
├── layouts/
│   ├── app.blade.php           ← layout utama (navbar, footer)
│   └── admin.blade.php         ← layout admin panel
├── products/
│   ├── index.blade.php
│   └── show.blade.php
├── cart/index.blade.php
├── checkout/index.blade.php
├── orders/index.blade.php
└── admin/
    ├── dashboard/index.blade.php
    ├── products/{index,create,edit}.blade.php
    ├── categories/{index,create,edit}.blade.php
    └── orders/{index,show}.blade.php
```
