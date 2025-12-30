<<<<<<< HEAD
# UAP_WEB

=======
>>>>>>> f9f88fa (Initial commit - Coffee Shop Laravel Project)
# ☕ Coffee Shop Management System

Aplikasi manajemen Coffee Shop berbasis Laravel yang digunakan untuk mengelola kategori, produk, dan menu coffee, lengkap dengan sistem autentikasi (login & register) serta CRUD.

Project ini dibuat sebagai bagian dari pembelajaran Pemrograman Web menggunakan Laravel + Tailwind CSS.

---

## ✨ Fitur Utama

### 🔐 Autentikasi
- Login
- Register
- Logout
- Proteksi halaman (hanya user login yang bisa mengakses dashboard)

### 📊 Dashboard
- Ringkasan data coffee & product
- Total menu coffee
- Total data produk
- Total stok produk

### 📁 Category (CRUD)
- Tambah kategori
- Edit kategori
- Hapus kategori
- List kategori

### 📦 Product (CRUD + Relasi)
- Tambah produk
- Edit produk
- Hapus produk
- Relasi **Product → Category**
- Field: nama, kategori, deskripsi, harga, stok

### ☕ Coffee Menu (CRUD + Image)
- Tambah coffee
- Edit coffee
- Hapus coffee
- Upload gambar coffee
- Tampilan grid card (image + description)
- Field: nama, gambar, deskripsi

---

## 🛠️ Teknologi yang Digunakan

- **Laravel** 10.x
- **PHP** 8.x
- **MySQL**
- **Tailwind CSS**
- **Vite**
- **Laragon** (Local Development)

---

## 🗂️ Struktur Database (Ringkas)

### `categories`
- id
- name
- created_at
- updated_at

### `products`
- id
- category_id
- name
- description
- price
- stock
- created_at
- updated_at

### `coffees`
- id
- name
- image
- description
- created_at
- updated_at

### `users`
- id
- name
- email
- password
- created_at
- updated_at

---

## 🚀 Cara Menjalankan Project

### 1️⃣ Clone Repository
```bash
git clone https://github.com/username/coffee-shop.git
cd coffee-shop
````

### 2️⃣ Install Dependency

```bash
composer install
npm install
```

### 3️⃣ Copy Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Setting Database

Edit file `.env`

```env
DB_DATABASE=coffee_shop
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Migrasi Database

```bash
php artisan migrate
```

### 6️⃣ Storage Link (untuk image)

```bash
php artisan storage:link
```

### 7️⃣ Jalankan Server

```bash
php artisan serve
npm run dev
```

Akses aplikasi di:

```
http://127.0.0.1:8000
```

---

## 🔑 Akun

Silakan register terlebih dahulu, lalu login untuk mengakses dashboard.

---

## 📌 Catatan

* Project ini menggunakan **session-based authentication**
* Menu Coffee dipisahkan dari Product karena bersifat **katalog visual**
* Struktur database dibuat agar mudah dikembangkan ke tahap selanjutnya

---

## 👩‍💻 Author

Unizila Putri Asran
202310370311439

---

## 📄 License

Project ini dibuat untuk keperluan remidi Ujian Akhir Praktikum Pemrograman Web.
