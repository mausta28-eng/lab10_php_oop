-- Jalankan pada database latihan_oop melalui phpMyAdmin.
-- Perintah ini mengasumsikan tabel users sudah memiliki kolom id, nama, dan email
-- dari Praktikum 10. Jalankan satu kali saja.

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '',
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Pastikan email unik. Jika perintah ini gagal, periksa apakah ada email duplikat.
ALTER TABLE users
    ADD UNIQUE KEY unique_email (email);

-- Setelah membuat akun melalui halaman Registrasi, akun dapat dinaikkan menjadi admin
-- dengan mengganti alamat email di bawah sesuai akun uji milik sendiri.
-- UPDATE users SET role = 'admin' WHERE email = 'email-admin-kamu@example.com';
