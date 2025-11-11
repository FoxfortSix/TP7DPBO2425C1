```
# Tugas Praktikum 7 - Desain Pemrograman Berorientasi Objek (TP7DPBO2425C1)

Saya **Mochamamd Azka Basria** dengan NIM **2405170** mengerjakan Tugas Praktikum 7 dalam mata kuliah **Desain Pemrograman Berorientasi Objek** untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

_Repository_ ini merupakan implementasi **konsep OOP (Object-Oriented Programming)** berbasis **PHP Native** dengan penerapan alur CRUD dan koneksi ke database **MySQL**. Studi kasus yang diangkat adalah **Toko Elektronik**, yang memungkinkan pengelolaan data produk, pelanggan, serta transaksi penjualan secara terintegrasi.

---

## Fitur Utama

### **Produk**
- Menambahkan data produk baru (Create)
- Melihat daftar produk (Read)
- Mengubah data produk (Update)
- Menghapus data produk (Delete)

### **Pelanggan**
- Menambahkan data pelanggan baru
- Melihat seluruh pelanggan
- Mengubah data pelanggan
- Menghapus pelanggan

### **Transaksi**
- Mencatat transaksi baru antara pelanggan dan produk
- Menampilkan daftar transaksi dengan nama pelanggan & produk
- Mengubah status transaksi
- Menghapus data transaksi

---

## Konsep OOP yang Diterapkan

- **Class & Object:** Setiap entitas (`Product`, `Customer`, `Transaction`) dibuat sebagai kelas mandiri dengan properti dan metode CRUD.
- **Encapsulation:** Atribut disimpan sebagai variabel anggota dan diakses melalui metode.
- **Database Handling via Class:** Kelas `Database` bertanggung jawab atas koneksi menggunakan PDO dan *prepared statement*.
- **Prepared Statement:** Seluruh query database dijalankan secara aman dengan parameter binding untuk mencegah SQL Injection.
- **Modular Folder Structure:** Pemisahan antara file `config`, `class`, dan `view` untuk menjaga keteraturan program.

---

## Struktur Folder

```

TP7DPBO2425C1/
│
├── config/
│ └── database.php
│
├── class/
│ ├── Product.php
│ ├── Customer.php
│ └── Transaction.php
│
├── view/
│ ├── product/
│ │ ├── product.php
│ │ ├── product_create.php
│ │ ├── product_edit.php
│ │
│ ├── customer/
│ │ ├── customer.php
│ │ ├── customer_create.php
│ │ ├── customer_edit.php
│ │
│ └── transaction/
│ ├── transaction.php
│ ├── transaction_create.php
│ ├── transaction_edit.php
│
├── index.php
├── toko_elektronik_db.sql
└── README.md

````

---

## Struktur Database

Nama Database: **toko_elektronik_db**

**1. Tabel `customers`**
Tabel ini menyimpan data pelanggan toko elektronik.
Kolom yang digunakan:

* `id` : tipe **INT**, sebagai primary key dan auto increment.
* `name` : tipe **VARCHAR(100)**, menyimpan nama pelanggan.
* `email` : tipe **VARCHAR(100)**, wajib unik untuk setiap pelanggan.
* `phone` : tipe **VARCHAR(20)**, nomor telepon pelanggan.
* `address` : tipe **TEXT**, menyimpan alamat lengkap pelanggan.
* `created_at` : tipe **TIMESTAMP**, mencatat waktu data dibuat secara otomatis.

---

**2. Tabel `products`**
Tabel ini digunakan untuk menyimpan data produk elektronik yang dijual.
Kolom yang digunakan:

* `id` : tipe **INT**, sebagai primary key dan auto increment.
* `name` : tipe **VARCHAR(150)**, menyimpan nama produk.
* `category` : tipe **VARCHAR(100)**, menyimpan kategori produk (misalnya Laptop, Aksesoris, Monitor).
* `price` : tipe **DECIMAL(12,2)**, menyimpan harga produk.
* `stock` : tipe **INT**, jumlah stok barang yang tersedia.
* `created_at` : tipe **TIMESTAMP**, mencatat waktu penambahan data.

---

**3. Tabel `transactions`**
Tabel ini menyimpan data transaksi antara pelanggan dan produk.
Kolom yang digunakan:

* `id` : tipe **INT**, sebagai primary key dan auto increment.
* `customer_id` : tipe **INT**, relasi ke tabel `customers`.
* `product_id` : tipe **INT**, relasi ke tabel `products`.
* `quantity` : tipe **INT**, jumlah produk yang dibeli.
* `total_price` : tipe **DECIMAL(12,2)**, menyimpan total harga transaksi.
* `transaction_date` : tipe **DATETIME**, waktu transaksi dilakukan.
* `status` : tipe **ENUM('pending', 'paid', 'cancelled')**, status pembayaran transaksi.

Relasi antar tabel:

* `transactions.customer_id` → `customers.id`
* `transactions.product_id` → `products.id`

---

## Alur Program

1. **Pengguna membuka halaman utama (`index.php`).**
2. Sistem menampilkan menu navigasi untuk mengakses halaman `Produk`, `Pelanggan`, dan `Transaksi`.
3. Pada setiap halaman, pengguna dapat melakukan operasi CRUD lengkap.
4. Semua data disimpan ke dalam database MySQL melalui class OOP.
5. Desain menggunakan **Tailwind CSS (CDN)** untuk tampilan modern, responsif, dan konsisten di seluruh halaman.

---

## Instalasi dan Menjalankan Program

1. Pastikan XAMPP berjalan (Apache dan MySQL aktif).
2. Clone repository ini ke dalam folder `htdocs`:
   ```bash
   git clone https://github.com/USERNAME/TP7DPBO2425C1.git
````

3. Buat database baru di phpMyAdmin dengan nama:

   ```
   toko_elektronik_db
   ```

4. Import file **`toko_elektronik_db.sql`** yang terdapat di folder utama.
5. Jalankan aplikasi melalui browser:

   ```
   http://localhost/TP7DPBO2425C1/
   ```

---

## Dokumentasi CRUD

### Dokumentasi Product

1. Product:

- Create Product:
  Sebelum:
  ![alt text](/dokumentasi/product%20create%20proses.png)
  Proses:
  ![alt text](/dokumentasi/product%20create%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/product%20create%20sesudah.png)

- Edit Product:
  Sebelum:
  ![alt text](/dokumentasi/product%20edit%20sebelum.png)
  Proses:
  ![alt text](/dokumentasi/product%20edit%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/product%20delete%20sesudah.png)

- Delete Product:
  Sebelum:
  ![alt text](/dokumentasi/product%20delete%20seblum.png)
  Proses:
  ![alt text](/dokumentasi/product%20delete%20sesudah.png)

2. Customer:

- Create Customer:
  Sebelum:
  ![alt text](/dokumentasi/customer%20create%20sebelum.png)
  Proses:
  ![alt text](/dokumentasi/customer%20create%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/customer%20create%20sesudah.png)

- Edit Customer:
  Sebelum:
  ![alt text](/dokumentasi/customer%20create%20sesudah.png)
  Proses:
  ![alt text](/dokumentasi/customer%20edit%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/customer%20edit%20sesudah.png)

- Delete Customer:
  Sebelum:
  ![alt text](/dokumentasi/customer%20edit%20sesudah.png)
  Proses:
  ![alt text](/dokumentasi/customer%20delete%20sesudah.png)

3. Transaction:

- Create Transaction:
  Sebelum:
  ![alt text](/dokumentasi/create%20transaction%20sebelum.png)
  Proses:
  ![alt text](/dokumentasi/create%20transaction%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/create%20transaction%20sesudah.png)

- Edit Transaction:
  Sebelum:
  ![alt text](/dokumentasi/edit%20transaction%20sebelum.png)
  Proses:
  ![alt text](/dokumentasi/edit%20transaction%20proses.png)
  Sesudah:
  ![alt text](/dokumentasi/edit%20transaction%20sesudah.png)

- Delete Transaction:
  Sebelum:
  ![alt text](/dokumentasi/delete%20transaction%20sebelum.png)
  Proses:
  ![alt text](/dokumentasi/delete%20transaction%20sesudah.png)
