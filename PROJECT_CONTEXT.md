# Project Context

Project Name: NOIRVÉ Fashion Store  
Type: Web-Based E-Commerce Application  
Framework: Laravel 10+  
Frontend: Bootstrap 5 (Blade Template)  
Architecture: MVC + Service Layer + Repository Pattern  

---

## Overview

NOIRVÉ Fashion Store adalah aplikasi e-commerce berbasis web yang digunakan untuk menjual produk fashion secara online. Sistem ini memungkinkan user untuk melakukan pembelian produk dengan mudah serta memberikan admin kontrol penuh terhadap manajemen produk dan pesanan.

---

## Objectives

- Mempermudah proses penjualan produk fashion secara online
- Mengelola produk, kategori, dan stok secara terstruktur
- Menyediakan sistem checkout dan manajemen order
- Memberikan dashboard admin untuk monitoring bisnis

---

## User Roles

### 1. Customer
- Register & Login
- Browse produk
- Melihat detail produk
- Menambahkan ke cart
- Checkout & melakukan order
- Melihat status pesanan

### 2. Admin
- Login ke dashboard admin
- CRUD produk & kategori
- Mengelola stok
- Melihat dan mengupdate order
- Monitoring penjualan

---

## System Architecture

Menggunakan pendekatan:

Request → Controller → Service → Repository → Model → Database

---

## Folder Structure

- Controllers: Menangani HTTP request & response
- Services: Berisi business logic utama
- Repositories: Akses database (query & data handling)
- Models: Representasi tabel database (Eloquent ORM)
- Requests: Validasi input (FormRequest)
- Views: Blade template (UI)

---

## Rules

- Controller hanya handle request & response
- Semua business logic wajib di Service
- Query database hanya di Repository
- Gunakan FormRequest untuk validasi
- Gunakan Eloquent ORM (hindari raw query jika tidak perlu)
- Response menggunakan standar JSON (untuk API) atau View (untuk web)
- Gunakan naming yang konsisten dan jelas

---

## Naming Convention

- Controller: ProductController, OrderController
- Service: ProductService, OrderService
- Repository: ProductRepository, OrderRepository
- Model: Product, Order, User
- Request: StoreProductRequest, UpdateOrderRequest

---

## Core Modules

### 1. Authentication
- Login
- Register
- Logout

### 2. Product Management
- List produk
- Detail produk
- Kategori produk

### 3. Cart System
- Add to cart
- Update quantity
- Remove item

### 4. Checkout System
- Input alamat
- Pilih metode pembayaran
- Create order

### 5. Order Management
- Status: pending, processing, shipped, completed
- Tracking order

### 6. Admin Dashboard
- CRUD produk
- Kelola order
- Statistik penjualan

---

## Database Entities

- users
- products
- categories
- carts
- orders
- order_items

---

## Data Flow

1. User memilih produk
2. Produk masuk ke cart
3. User melakukan checkout
4. Sistem membuat order
5. Admin memproses order
6. Status order diperbarui hingga selesai

---

## UI/UX Guidelines

- Desain minimalis (dark / monochrome)
- Fokus pada produk (visual first)
- Navigasi sederhana
- Responsive (mobile-friendly)

---

## Future Improvements

- Payment gateway integration (Midtrans)
- Wishlist feature
- Product recommendation
- Mobile app integration (Flutter)

---

## Development Notes

- Gunakan migration & seeder untuk setup database
- Pisahkan logic agar mudah maintain
- Gunakan reusable component di Blade
- Gunakan .env untuk konfigurasi sensitif

---