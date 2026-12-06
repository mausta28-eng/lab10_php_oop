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