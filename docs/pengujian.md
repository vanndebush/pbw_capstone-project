# Pengujian Pekan 1
- Penguji : Stella
- Tanggal : 26-Desember-2026
- Browser : Chrome

Isi kolom Hasil dengan Lulus atau Gagal. Jika gagal, tulis nomor issue GitHub di kolom Catatan.

| No | Yang Diuji | Langkah | Hasil yang Diharapkan | Hasil | Catatan |
| --- | --- | --- | --- | --- | --- |
| 1 | Halaman utama | Buka halaman utama | Artikel, galeri, dan jadwal tampil | Lulus | Semua tampil dengan baik |
| 2 | Tema gelap | Klik tombol matahari di menu | Warna berubah dan semua teks terbaca | Lulus | Bekerja dengan Baik |
| 3 | Login salah | Login dengan password salah | Muncul pesan "Username atau password salah" | Lulus | Bekerja dengan Baik |
| 4 | Login benar | Login dengan akun demo | Masuk ke Dashboard | Lulus | Bisa masuk ke Dashboard |
| 5 | Admin tanpa login | Logout, lalu buka `views/admin.php` | Kembali ke halaman login | Lulus | Berhasil kembali ke halaman Login |
| 6 | Tambah artikel | Tambah artikel dengan gambar JPG di bawah 500 KB | Artikel muncul di admin dan halaman utama | Lulus | Berhasil memunculkan gambar |
| 7 | Artikel tanpa gambar | Tambah artikel tanpa gambar | Tersimpan, tidak ada gambar rusak | Lulus | Berhasil tersimpan tanpa gambar |
| 8 | Ubah artikel | Ubah judul artikel buatan sendiri | Judul berubah, tanggal tetap sama | Lulus | Berhasil merubah judul dan tidak merubah tanggal |
| 9 | Tanda kutip | Beri judul Kata "bijak", simpan, lalu buka lagi | Judul tampil utuh | Lulus | Berhasil tampil utuh |
| 10 | Kode di isi | Isi artikel dengan `<script>alert(1)</script>` | Tampil sebagai teks, tidak muncul pop-up | Lulus | Berhasil karna menjadi teks biasa |
| 11 | File bukan gambar | Ubah nama file `.txt` menjadi `.jpg`, lalu upload | Ditolak dengan pesan | Lulus | Berhasil menolak file |
| 12 | Gambar terlalu besar | Upload gambar di atas 500 KB | Ditolak dengan pesan | Lulus | Berhasil menolak dengan pesan |
| 13 | Cari artikel | Ketik minimal 3 huruf dari sebuah judul | Hanya artikel yang cocok tampil | Lulus | Berhasil menampilkan artikel yang cocok |
| 14 | Hapus artikel | Hapus artikel buatan sendiri | Artikel hilang | Lulus | Berhasil Menghapus Artikel |
| 15 | Tambah foto galeri | Tambah foto di menu Galleries | Foto muncul di galeri halaman utama | Lulus | Berhasil memunculkan gambar yang telah di tambahkan |
| 16 | Ubah judul foto galeri | Ubah judul foto buatan sendiri | Judul berubah | Lulus | Berhasil menampilkan judul yang di ubah |
| 17 | Hapus foto galeri | Hapus foto buatan sendiri | Foto hilang dari galeri | Lulus | Berhasil menghapus foto |
| 18 | Kalender mood | Klik tanggal yang punya titik warna | Judul dan mood tampil di bawah kalender | Lulus | Berhasil menampilkan judul dan mood |
| 19 | Tampilan HP | Tekan F12, lalu pilih tampilan ponsel | Halaman rapi, tidak terpotong | Lulus | Berhasil menampilkan tampilan yang rapih |
