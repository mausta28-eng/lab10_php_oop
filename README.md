<<<<<<< HEAD
# Praktikum Pemrograman Web 10, 11, dan 12

Repository ini berisi hasil pengerjaan Praktikum Pemrograman Web menggunakan PHP, MySQL, HTML, CSS, dan JavaScript.

## Identitas

- Nama: Eka Maulana Prasetia
- Mata Kuliah: Pemrograman Web
- Project: Lab10 PHP OOP

---

# Praktikum 10 — PHP Object Oriented Programming

## Tujuan
Mempelajari konsep Object Oriented Programming (OOP) menggunakan PHP.

## Materi
- Pengenalan class dan object.
- Property dan method.
- Constructor.
- Encapsulation.
- Koneksi database menggunakan MySQLi.
- Operasi CRUD data.

## Screenshot Praktikum 10

<!-- Masukkan screenshot Praktikum 10 di bagian ini -->

---

# Praktikum 11 — Autentikasi dan Manajemen Sesi

## Tujuan
Menerapkan sistem autentikasi pengguna dan pembatasan hak akses menggunakan PHP Session.

## Fitur
- Registrasi pengguna.
- Login dan logout.
- Password hashing.
- Manajemen session.
- Dashboard pengguna.
- Pembatasan akses berdasarkan role user dan admin.

## Screenshot Praktikum 11

### 1. Registrasi Berhasil
![Registrasi Berhasil](screenshot/01-registrasi_berhasil.png)

### 2. Halaman Login
![Login](screenshot/02-login.png)

### 3. Dashboard Pengguna
![Dashboard](screenshot/03-dashboard.png)

### 4. Pengujian Role User
![Role User](screenshot/04-role-user-403.png)

### 5. Pengujian Role Admin
![Role Admin](screenshot/05-role-admin.png)

## Kesimpulan Praktikum 11

Praktikum 11 berhasil menerapkan autentikasi dan manajemen sesi PHP. Fitur yang dibuat meliputi registrasi, login, logout, session, password hashing, dashboard, serta pembatasan hak akses berdasarkan role user dan admin.

---

# Praktikum 12 — REST API dan Fetch API

## Tujuan
Mempelajari cara membuat REST API menggunakan PHP dan mengambil serta mengelola data menggunakan Fetch API JavaScript tanpa reload halaman secara manual.

## Teknologi
- PHP
- MySQL
- JavaScript
- Fetch API
- JSON
- XAMPP

## Fitur yang Dibuat

1. **GET** — Mengambil dan menampilkan data artikel.
2. **POST** — Menambahkan artikel baru.
3. **PUT** — Memperbarui data artikel.
4. **DELETE** — Menghapus artikel.

## Screenshot Praktikum 12

### 1. Pengujian API GET
![API GET](screenshot/06-api-get-json.png.png)

### 2. Menampilkan Data Artikel dengan Fetch API
![Fetch API GET](screenshot/07-fetch-api-get.png.png)

### 3. Menambahkan Artikel dengan Fetch API
![Fetch API POST](screenshot/08-fetch-api-post.png.png)

### 4. Data Artikel Berhasil Disimpan ke Database
![Data Database](screenshot/09-data-post-database.png.png)

### 5. Mengubah Artikel dengan Fetch API PUT
![Fetch API PUT](screenshot/10-fetch-put-delete.png.png)

### 6. Menghapus Artikel dengan Fetch API DELETE
![Fetch API DELETE](screenshot/11-fetch-api-delete.png.png)

## Kesimpulan Praktikum 12

Praktikum 12 berhasil menerapkan REST API menggunakan PHP dan Fetch API JavaScript. Pengujian dilakukan melalui metode GET, POST, PUT, dan DELETE. Data artikel dapat diambil, ditambahkan, diperbarui, dan dihapus melalui API dengan format JSON.

---

# Kesimpulan Keseluruhan

Melalui Praktikum 10, 11, dan 12, saya mempelajari pengembangan aplikasi web menggunakan PHP dan MySQL. Materi yang dipelajari meliputi pemrograman berorientasi objek, autentikasi pengguna, manajemen session, REST API, serta penggunaan Fetch API JavaScript untuk mengelola data secara dinamis.

Repository ini dibuat sebagai dokumentasi hasil pembelajaran dan pengerjaan praktikum Pemrograman Web.
=======
# Praktikum 10 — PHP OOP dan Framework Modular

## Deskripsi
Project ini merupakan hasil Praktikum 10 Pemrograman Web tentang PHP Object-Oriented Programming (OOP) dan Framework Modular.

Materi yang dipelajari meliputi:
- Class dan Object.
- Property, Method, dan Constructor.
- Class Library Form.
- Class Database menggunakan MySQLi.
- Integrasi Form dan Database.
- Template dan Modular Programming.
- Routing menggunakan index.php.
- URL Rewrite menggunakan .htaccess.

## Perangkat yang Digunakan
- XAMPP
- Visual Studio Code
- PHP
- MySQL / phpMyAdmin
- Google Chrome
- Git dan GitHub

## Struktur Folder

```text
lab10_php_oop/
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── screenshot/
├── config.php
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── test_database.php
├── integrasi.php
├── index.php
├── .htaccess
└── README.md
```

## Konfigurasi Database

1. Aktifkan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin.
3. Buat database bernama `latihan_oop`.
4. Buat tabel `users` dengan kolom id, nama, dan email.

## Cara Menjalankan

1. Simpan folder project di dalam `htdocs`.
2. Aktifkan Apache dan MySQL.
3. Sesuaikan konfigurasi database pada config.php.
4. Buka browser.
5. Akses http://localhost/lab10_php_oop/

## Daftar Route

- `/artikel/index` — Daftar Artikel.
- `/artikel/tambah` — Tambah Artikel.
- `/artikel/ubah` — Ubah Artikel.
- `/admin/rahasia` — Pengujian halaman 404.

## Dokumentasi Screenshot

Seluruh dokumentasi hasil praktikum disimpan di folder screenshot.

## Kesimpulan

Melalui praktikum ini, saya mempelajari penerapan konsep OOP pada PHP, penggunaan class Form dan Database, serta pembuatan aplikasi modular menggunakan routing. Praktikum ini membantu memahami bagaimana membuat program PHP yang lebih terstruktur dan mudah dikembangkan.
>>>>>>> origin/main
