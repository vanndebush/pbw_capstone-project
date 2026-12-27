# Panduan Instalasi

## Kebutuhan
- PHP 8.0 atau lebih baru, dengan ekstensi mysqli, curl, dan mbstring aktif
- MySQL atau MariaDB
- XAMPP atau Laragon
- Git

## 1. Ambil Kode
Buka Git Bash di folder C:\xampp\htdocs (XAMPP) atau C:\laragon\www (Laragon), lalu jalankan:

```bash
git clone https://github.com/vanndebush/pbw_capstone-project.git
cd pbw_capstone-project
```
## 2. Siapkan Database
1. Jalankan Apache dan MySQL.
2. Buka http://localhost/phpmyadmin.
3. Buat database pbw_daily-journal dengan collation utf8mb4_general_ci.
4. Klik database tersebut, buka tab Import, pilih database.sql, lalu jalankan.
## 3. Aturan Koneksi Database
```bash
cp config/connection.example.php config/connection.php
```

Buka config/connection.php, lalu sesuaikan $username dan $password jika database Anda tidak memakai root tanpa password.
## 4. Atur API Key  AI (Opsional)
Aplikasi tetap berjalan tanpa langkah ini. Fitur AI saja yang tidak aktif.

1. Buat API key gratis di https://console.groq.com/keys.
2. Salin file contohnya:
    ```bash
        cp config/ai.example.php config/ai.php
    ```
3. Isi AI_API_KEY di config/ai.php dengan API key tersebut.

File config/connection.php dan config/ai.php tidak ikut masuk ke repo. Jangan menulis API key di file lain.
## 5. Buka Aplikasi
- Halaman utama: http://localhost/pbw_capstone-project/
- Halaman login: http://localhost/pbw_capstone-project/views/login.php