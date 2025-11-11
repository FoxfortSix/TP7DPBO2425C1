# Tugas Praktikum 7 - Desain Pemrograman Berorientasi Objek (TP7DPBO2425C1)

Saya **Mochamamd Azka Basria** dengan NIM **2405170** mengerjakan Tugas Praktikum 7 dalam mata kuliah **Desain Pemrograman Berorientasi Objek** untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

_Repository_ ini merupakan implementasi **konsep OOP (Object-Oriented Programming)** berbasis **PHP Native** dengan penerapan alur CRUD dan koneksi ke database **MySQL**. Studi kasus yang diangkat adalah **Toko Elektronik**, yang memungkinkan pengelolaan data produk, pelanggan, serta transaksi penjualan secara terintegrasi.

---

## Fitur Utama

### Product (CRUD)

- Menambahkan data produk baru (**C**reate)
- Melihat daftar produk (**R**ead)
- Mengubah data produk (**U**pdate)
- Menghapus data produk (**D**elete)

### Customer (CRUD)

- Menambahkan data pelanggan baru
- Melihat seluruh pelanggan
- Mengubah data pelanggan
- Menghapus pelanggan

### Transaction (CRUD)

- Mencatat transaksi baru antara pelanggan dan produk
- Menampilkan daftar transaksi dengan nama pelanggan & produk
- Mengubah status transaksi
- Menghapus data transaksi

---

## Konsep OOP yang Diterapkan

- **Class & Object:** Setiap entitas (`Product`, `Customer`, `Transaction`) dibuat sebagai kelas mandiri dengan properti dan metode CRUD.
- **Encapsulation:** Atribut disimpan sebagai variabel anggota dan diakses melalui metode.
- **Database Handling via Class:** Kelas `Database` bertanggung jawab atas koneksi menggunakan PDO dan _prepared statement_.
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
│ │ ├── product\_create.php
│ │ └── product\_edit.php
│ │
│ ├── customer/
│ │ ├── customer.php
│ │ ├── customer\_create.php
│ │ └── customer\_edit.php
│ │
│ └── transaction/
│ ├── transaction.php
│ ├── transaction\_create.php
│ └── transaction\_edit.php
│
├── index.php
├── toko\_elektronik\_db.sql
└── README.md

```

---

## Struktur Database

Nama Database: **toko_elektronik_db**

### 1. Tabel `customers`

Tabel ini menyimpan data pelanggan toko elektronik.

| Kolom        | Tipe Data        | Keterangan                         |
| :----------- | :--------------- | :--------------------------------- |
| `id`         | **INT**          | Primary key, Auto Increment.       |
| `name`       | **VARCHAR(100)** | Nama pelanggan.                    |
| `email`      | **VARCHAR(100)** | Wajib unik.                        |
| `phone`      | **VARCHAR(20)**  | Nomor telepon pelanggan.           |
| `address`    | **TEXT**         | Alamat lengkap pelanggan.          |
| `created_at` | **TIMESTAMP**    | Waktu data dibuat secara otomatis. |

### 2. Tabel `products`

Tabel ini digunakan untuk menyimpan data produk elektronik yang dijual.

| Kolom        | Tipe Data         | Keterangan                                    |
| :----------- | :---------------- | :-------------------------------------------- |
| `id`         | **INT**           | Primary key, Auto Increment.                  |
| `name`       | **VARCHAR(150)**  | Nama produk.                                  |
| `category`   | **VARCHAR(100)**  | Kategori produk (misalnya Laptop, Aksesoris). |
| `price`      | **DECIMAL(12,2)** | Harga produk.                                 |
| `stock`      | **INT**           | Jumlah stok barang yang tersedia.             |
| `created_at` | **TIMESTAMP**     | Waktu penambahan data.                        |

### 3. Tabel `transactions`

Tabel ini menyimpan data transaksi antara pelanggan dan produk.

| Kolom              | Tipe Data                                | Keterangan                   |
| :----------------- | :--------------------------------------- | :--------------------------- |
| `id`               | **INT**                                  | Primary key, Auto Increment. |
| `customer_id`      | **INT**                                  | Relasi ke tabel `customers`. |
| `product_id`       | **INT**                                  | Relasi ke tabel `products`.  |
| `quantity`         | **INT**                                  | Jumlah produk yang dibeli.   |
| `total_price`      | **DECIMAL(12,2)**                        | Total harga transaksi.       |
| `transaction_date` | **DATETIME**                             | Waktu transaksi dilakukan.   |
| `status`           | **ENUM('pending', 'paid', 'cancelled')** | Status pembayaran transaksi. |

---

## Relasi Antar Tabel

- `transactions.customer_id` → `customers.id` (Foreign Key)
- `transactions.product_id` → `products.id` (Foreign Key)

---

## Alur Program

1.  **Pengguna membuka halaman utama (`index.php`).**
2.  Sistem menampilkan menu navigasi untuk mengakses halaman `Produk`, `Pelanggan`, dan `Transaksi`.
3.  Pada setiap halaman, pengguna dapat melakukan operasi CRUD lengkap.
4.  Semua data disimpan ke dalam database MySQL melalui class OOP.
5.  Desain menggunakan **Tailwind CSS (CDN)** untuk tampilan modern, responsif, dan konsisten di seluruh halaman.

---

## Instalasi dan Menjalankan Program

1.  Pastikan XAMPP berjalan (Apache dan MySQL aktif).
2.  Clone repository ini ke dalam folder `htdocs`:
    ```bash
    git clone [https://github.com/USERNAME/TP7DPBO2425C1.git](https://github.com/USERNAME/TP7DPBO2425C1.git)
    ```
3.  Buat database baru di phpMyAdmin dengan nama:
    ```
    toko_elektronik_db
    ```
4.  Import file **`toko_elektronik_db.sql`** yang terdapat di folder utama.
5.  Jalankan aplikasi melalui browser:
    ```
    http://localhost/TP7DPBO2425C1/
    ```

---

## Dokumentasi CRUD

### 1. Produk

#### Create Product

| Tahap       | Deskripsi                                       | Gambar                                                                     |
| :---------- | :---------------------------------------------- | :------------------------------------------------------------------------- |
| **Sebelum** | Tampilan sebelum mengisi data.                  | ![Tampilan Sebelum Membuat Produk](dokumentasi/product_create_sebelum.png) |
| **Proses**  | Tampilan saat proses pengisian data/konfirmasi. | ![Proses Pembuatan Produk](dokumentasi/product_create_proses.png)          |
| **Sesudah** | Tampilan daftar produk setelah penambahan.      | ![Hasil Pembuatan Produk](dokumentasi/product_create_sesudah.png)          |

#### Edit Product

| Tahap       | Deskripsi                                        | Gambar                                                              |
| :---------- | :----------------------------------------------- | :------------------------------------------------------------------ |
| **Sebelum** | Data produk yang akan diubah.                    | ![Data Produk Sebelum Diedit](dokumentasi/product_edit_sebelum.png) |
| **Proses**  | Tampilan saat proses pengubahan data/konfirmasi. | ![Proses Edit Produk](dokumentasi/product_edit_proses.png)          |
| **Sesudah** | Tampilan daftar produk setelah perubahan.        | ![Hasil Edit Produk](dokumentasi/product_edit_sesudah.png)          |

#### Delete Product

| Tahap       | Deskripsi                                   | Gambar                                                                 |
| :---------- | :------------------------------------------ | :--------------------------------------------------------------------- |
| **Sebelum** | Data produk yang akan dihapus.              | ![Data Produk Sebelum Dihapus](dokumentasi/product_delete_sebelum.png) |
| **Proses**  | (Biasanya konfirmasi pop-up, jika ada.)     | -                                                                      |
| **Sesudah** | Tampilan daftar produk setelah penghapusan. | ![Hasil Delete Produk](dokumentasi/product_delete_sesudah.png)         |

---

### 2. Pelanggan

#### Create Customer

| Tahap       | Deskripsi                                       | Gambar                                                                         |
| :---------- | :---------------------------------------------- | :----------------------------------------------------------------------------- |
| **Sebelum** | Tampilan sebelum mengisi data.                  | ![Tampilan Sebelum Membuat Pelanggan](dokumentasi/customer_create_sebelum.png) |
| **Proses**  | Tampilan saat proses pengisian data/konfirmasi. | ![Proses Pembuatan Pelanggan](dokumentasi/customer_create_proses.png)          |
| **Sesudah** | Tampilan daftar pelanggan setelah penambahan.   | ![Hasil Pembuatan Pelanggan](dokumentasi/customer_create_sesudah.png)          |

#### Edit Customer

| Tahap       | Deskripsi                                        | Gambar                                                                  |
| :---------- | :----------------------------------------------- | :---------------------------------------------------------------------- |
| **Sebelum** | Data pelanggan yang akan diubah.                 | ![Data Pelanggan Sebelum Diedit](dokumentasi/customer_edit_sebelum.png) |
| **Proses**  | Tampilan saat proses pengubahan data/konfirmasi. | ![Proses Edit Pelanggan](dokumentasi/customer_edit_proses.png)          |
| **Sesudah** | Tampilan daftar pelanggan setelah perubahan.     | ![Hasil Edit Pelanggan](dokumentasi/customer_edit_sesudah.png)          |

#### Delete Customer

| Tahap       | Deskripsi                                      | Gambar                                                                     |
| :---------- | :--------------------------------------------- | :------------------------------------------------------------------------- |
| **Sebelum** | Data pelanggan yang akan dihapus.              | ![Data Pelanggan Sebelum Dihapus](dokumentasi/customer_delete_sebelum.png) |
| **Proses**  | (Biasanya konfirmasi pop-up, jika ada.)        | -                                                                          |
| **Sesudah** | Tampilan daftar pelanggan setelah penghapusan. | ![Hasil Delete Pelanggan](dokumentasi/customer_delete_sesudah.png)         |

---

### 3. Transaksi

#### Create Transaction

| Tahap       | Deskripsi                                       | Gambar                                                                            |
| :---------- | :---------------------------------------------- | :-------------------------------------------------------------------------------- |
| **Sebelum** | Tampilan sebelum mengisi data.                  | ![Tampilan Sebelum Membuat Transaksi](dokumentasi/create_transaction_sebelum.png) |
| **Proses**  | Tampilan saat proses pengisian data/konfirmasi. | ![Proses Pembuatan Transaksi](dokumentasi/create_transaction_proses.png)          |
| **Sesudah** | Tampilan daftar transaksi setelah penambahan.   | ![Hasil Pembuatan Transaksi](dokumentasi/create_transaction_sesudah.png)          |

#### Edit Transaction

| Tahap       | Deskripsi                                        | Gambar                                                                     |
| :---------- | :----------------------------------------------- | :------------------------------------------------------------------------- |
| **Sebelum** | Data transaksi yang akan diubah.                 | ![Data Transaksi Sebelum Diedit](dokumentasi/edit_transaction_sebelum.png) |
| **Proses**  | Tampilan saat proses pengubahan data/konfirmasi. | ![Proses Edit Transaksi](dokumentasi/edit_transaction_proses.png)          |
| **Sesudah** | Tampilan daftar transaksi setelah perubahan.     | ![Hasil Edit Transaksi](dokumentasi/edit_transaction_sesudah.png)          |

#### Delete Transaction

| Tahap       | Deskripsi                                      | Gambar                                                                        |
| :---------- | :--------------------------------------------- | :---------------------------------------------------------------------------- |
| **Sebelum** | Data transaksi yang akan dihapus.              | ![Data Transaksi Sebelum Dihapus](dokumentasi/delete_transaction_sebelum.png) |
| **Proses**  | (Biasanya konfirmasi pop-up, jika ada.)        | -                                                                             |
| **Sesudah** | Tampilan daftar transaksi setelah penghapusan. | ![Hasil Delete Transaksi](dokumentasi/delete_transaction_sesudah.png)         |

```

```
