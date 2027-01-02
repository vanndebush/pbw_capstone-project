# My Daily Journal
Aplikasi jurnal harian berbasis web dengan fitur AI yang memberi tag topik dan membaca mood tulisan. Proyek ini dibuat untuk Proyek Akhir Pemrograman Berbasis Web 2026.

## Demo

https://ujang-kedu.infinityfree.me

Cara memakai aplikasi ada di [User Guide](docs/user-guide.md).

## Fitur
- Login admin
- Tambah, ubah, hapus, dan cari artikel
- Galeri foto
- Tag otomatis dan penilaian mood dengan AI 
- Filter artikel berdasarkan tag 
- Kalender mood bulanan 

Semua fitur utama tetap berjalan tanpa AI.

## Teknologi
HTML, CSS, JavaScript, AJAX (jQuery), Bootstrap 5, PHP Native, dan MySQL/MariaDB.

## Cara Menjalankan
Langkah lengkap ada di [INSTALL.md](INSTALL.md). Ringkasnya:
1. Clone repo ini ke folder htdocs (XAMPP) atau www (Laragon).
2. Buat database pbw_daily-journal, lalu import database.sql.
3. Salin config/connection.example.php menjadi config/connection.php.
4. Buka http://localhost/pbw_capstone-project/.

## Susunan Folder 
| Folder | Isi |
| --- | --- |
| `assets` | CSS, JavaScript, gambar, dan favicon |
| `config` | Pengaturan database dan API key |
| `handlers` | File PHP yang memproses permintaan |
| `helpers` | Fungsi yang dipakai berulang |
| `views` | Halaman login dan admin |
| `docs` | Dokumen pengujian |
| `tests` | Skrip kecil untuk mencoba koneksi ke AI |

## Tim
| Nama | Peran |
| --- | --- |
| Bevann | Backend AI |
| Milla | Backend aplikasi |
| Bella | Frontend |
| Stella | QA dan dokumentasi |