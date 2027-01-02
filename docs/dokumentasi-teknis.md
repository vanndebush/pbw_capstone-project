# Dokumentasi Teknis

## 1. Gambaran Aplikasi
My Daily Journal adalah aplikasi jurnal harian. Admin menulis artikel dan mengelola galeri, sedangkan pengunjung membaca artikel di halaman utama. Fitur AI membantu admin memberi tag topik dan menilai mood setiap artikel.

## 2. Arsitektur
```mermaid
flowchart LR
A[Browser] -->|AJAX| B[PHP di handlers]
B -->|Query| C[(MySQL)]
B -->|cURL dan JSON| D[Groq API]
```

| BAGIAN | TUGAS |
| :--- | :--- |
| Browser | Menampilkan halaman dan mengirim permintaan |
| PHP | Memeriksa login, memproses data, dan memanggil AI |
| MySQL | Menyimpan artikel, galeri, tag, mood, dan catatan kegagalan |
| Groq API | Membaca isi artikel dan mengembalikan tag, mood, serta suasana |

Browser tidak pernah menghubungi Groq secara langsung. Semua permintaan melewati PHP supaya API key tidak terlihat oleh pengunjung.

## 3. Alur Analisis AI
1. Admin menekan tombol **Analisis AI** di halaman Articles.
2. assets/js/article-analysis.js mengirim id artikel ke handlers/article-analyze.php.
3. PHP memeriksa login, lalu mengambil artikel dari database.
4. helpers/ai.php mengirim judul dan isi artikel ke Groq.
5. Groq membalas dalam format JSON.
6. PHP memeriksa jawabannya: 3 sampai 5 tag, mood yang dikenal, dan suasana yang terisi.
7. helpers/article-analysis.php menyimpan hasilnya ke database.
8. Tabel artikel dimuat ulang tanpa memuat ulang halaman.

## 4. Rancangan Database
```mermaid
erDiagram
articles ||--o{ article_tags : memiliki
tags ||--o{ article_tags : dipakai
articles ||--o{ ai_logs : mencatat
```

| TABEL | ISI | KOLOM PENTING |
| :--- | :--- | :--- |
| `users` | Akun admin | `username`, `password` |
| `articles` | Artikel jurnal | `judul`, `isi`, `mood`, `suasana`, `dianalisis_pada` |
| `tags` | Daftar nama tag | `nama` |
| `article_tags` | Penghubung artikel dan tag | `article_id`, `tag_id` |
| `galleries` | Foto galeri | `judul`, `gambar` |
| `ai_logs` | Catatan kegagalan AI | `article_id`, `pesan`, `tanggal` |
Satu artikel bisa memiliki banyak tag, dan satu tag bisa dipakai banyak artikel. Karena itu keduanya dihubungkan oleh article_tags.

## 5. Integrasi AI
- Provider: Groq
- Model: openai/gpt-oss-20b
- Format jawaban: JSON dengan susunan yang ditentukan (json_schema)

Contoh jawaban AI:
```json
{
"tags": ["kopi", "pagi", "rutinitas"],
"mood": "positif",
"suasana": "semangat"
}
```
Prompt meminta tag umum berbahasa Indonesia, satu pilihan mood, dan satu kata suasana. Prompt juga meminta AI mengabaikan perintah yang tertulis di dalam jurnal.

Hasil analisis disimpan di database, sehingga AI tidak dipanggil lagi setiap kali halaman dibuka.

## 6. Penanganan Kegagalan
| KEJADIAN | YANG DILAKUKAN APLIKASI |
| :--- | :--- |
| API key belum diatur atau ditolak | Menampilkan pesan dan membuka form manual |
| Kuota habis | Menampilkan pesan dan membuka form manual |
| AI tidak menjawab dalam 20 detik | Menghentikan permintaan, lalu membuka form manual |
| Jawaban tidak sesuai format | Menolak jawaban, data lama tidak berubah |
Setiap kegagalan dicatat di tabel ai_logs. Artikel, galeri, dan pencarian tetap berjalan tanpa AI.

## 7. Keamanan
- Query yang menerima data pengguna memakai prepared statement.
- Teks dari database ditampilkan lewat fungsi e().
- Password disimpan dengan password_hash().
- API key dan data login database tidak disimpan di repo.
- Halaman admin dan file di handlers yang mengolah data hanya bisa dipakai setelah login.
- Jenis file gambar diperiksa dari isinya, bukan dari namanya.

## 8. Tampilan Publik

- **Filter tag:** daftar tag setiap artikel ditulis PHP di halaman, lalu `assets/js/tag-filter.js` menampilkan atau menyembunyikan artikel tanpa memuat ulang halaman.
- **Kalender mood:** `assets/js/mood-calendar.js` mengambil data JSON dari `handlers/mood-data.php`, lalu menggambar titik warna di tanggal artikel.

## 9. Hosting

Aplikasi berjalan di InfinityFree dengan PHP 8.4 dan MySQL. File `config/connection.php` dan `config/ai.php` dibuat langsung di server dan tidak ada di repo.
