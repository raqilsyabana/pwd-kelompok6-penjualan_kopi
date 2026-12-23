# Kelompok 6 Sistem Penjualan Kopi
Nama Anggota Kelompok 
1. Raqil Syabana (Ketua) -> 250202089
2. Muhammad Parsa Ramadhan -> 250102084
3. Tita Melda Safira -> 250102095

# Deskripsi Aplikasi
Aplikasi kasir berbasis web untuk mencatat penjualan kopi secara sederhana dengan alur pemesanan minuman custom ala Fore Coffee / Kopi Kenangan. Sistem ini memungkinkan kasir mengelola daftar menu kopi, mencatat pesanan pelanggan beserta pilihan suhu dan level gula untuk lebih dari satu item dalam satu transaksi, menghitung subtotal dan total bayar secara otomatis, melihat riwayat serta rincian transaksi, hingga mencetak struk pesanan.

# Daftar Fitur
1. **Login dan Logout (Session):** Autentikasi kasir untuk masuk ke sistem serta membatasi akses halaman lain sebelum pengguna berhasil login.
2. **CRUD Data Master Menu Kopi:** Menampilkan, menambah, mengubah, dan menghapus data menu kopi dilengkapi notifikasi status dan konfirmasi sebelum penghapusan.
3. **Input Transaksi Multi-Item:** Mencatat nama pelanggan dan lebih dari satu menu kopi dalam satu transaksi beserta pilihan suhu dan level gula.
4. **Perhitungan Otomatis:** Menghitung subtotal setiap item dan total pembayaran secara otomatis saat pesanan dimasukkan atau diubah.
5. **Riwayat dan Detail Transaksi:** Menampilkan daftar riwayat penjualan serta halaman rincian setiap transaksi dengan menggabungkan data kasir, transaksi, dan item menu menggunakan relasi `JOIN`.
6. **Hapus Transaksi:** Menghapus transaksi beserta seluruh rincian item terkait secara otomatis melalui konfirmasi.
7. **Validasi Form:** Memvalidasi input menggunakan JavaScript agar kolom wajib tidak kosong serta harga dan jumlah pesanan bernilai lebih dari nol.
8. **Cetak Struk:** Menampilkan nota pesanan yang siap dicetak dari halaman detail transaksi.

# Pembagian Tugas
| No | Nama Anggota | NIM | Fungsionalitas |
| :--- | :--- | :--- | :--- |
| 1 | Raqil Syabana (Ketua) | 250202089 | Login, logout, proteksi akses halaman (session), serta manajemen relasi database |
| 2 | Muhammad Parsa Ramadhan | 250102084 | Input transaksi multi-item, hitung subtotal dan total otomatis, riwayat transaksi, detail transaksi (`JOIN`), hapus transaksi, validasi pesanan, dan cetak struk |
| 3 | Tita Melda Safira | 250102095 | Pengelolaan data master menu kopi (tampil, tambah, ubah, hapus dengan konfirmasi) dan validasi form menu |

# Cara Instalasi
1. Pastikan **Laragon** (Apache dan MySQL) sudah terpasang di komputer.
2. Salin atau clone folder repositori `pwd-kelompok6-penjualan_kopi` ke dalam direktori `C:\laragon\www\`.
3. Buka **Laragon**, lalu klik **Start All** agar layanan Apache dan MySQL berjalan.
4. Buka **phpMyAdmin** di `http://localhost/phpmyadmin`, buat database baru bernama `db_penjualan-kopi`, lalu import file `database/db_penjualan-kopi.sql`.
5. Pastikan pengaturan koneksi database pada `koneksi.php` sesuai dengan Laragon lokal (host `localhost`, username `root`, password kosong, dan database `db_penjualan-kopi`).
6. Pastikan tabel `users` sudah memiliki minimal satu akun kasir agar dapat melakukan login.
7. Buka browser dan akses aplikasi melalui alamat:
   ```text
   http://localhost/pwd-kelompok6-penjualan_kopi/login.php
   ```