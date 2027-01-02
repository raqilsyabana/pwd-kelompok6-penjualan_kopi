<?php
/*
Nama  : Tita Melda Safira
NIM   : 250102095
Kelas : TI-2C
Fitur : Mengubah Data Menu Kopi Bagian UPDATE berdasarkan ID menu yang dipilih.
*/
// Memanggil file untuk mengecek login agar halaman tidak bisa diakses tanpa login
require_once "auth.php";
// Memanggil file koneksi agar halaman dapat terhubung ke database
require_once "koneksi.php";

// Mengambil nilai id_menu dari URL (GET) atau form (POST), dipastikan berupa angka, jika tidak ada diisi 0
$id = (int) ($_GET["id"] ?? $_POST["id_menu"] ?? 0);
if ($id <= 0) {
    die ("ID menu tidak valid. 
    <a href='daftar_menu.php'>Kembali</a>");
}

// Menyiapkan query SQL untuk mengambil data menu kopi berdasarkan id_menu yang diberikan, 
// menggunakan prepared statement untuk mencegah SQL Injection
$sql = "SELECT * FROM menu_kopi WHERE id_menu = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Gagal menyiapkan pernyataan: " . mysqli_error($koneksi));
}

// Mengisi tanda tanya (?) dalam query dengan nilai $id, mengeksekusi query, dan mengambil hasilnya
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
// Mengambil satu baris data dari hasil query sebagai array asosiatif
$data  = mysqli_fetch_assoc($hasil);
// Menutup statement SELECT karena data sudah diambil
mysqli_stmt_close($stmt);

// Jika data menu tidak ditemukan, hentikan eksekusi dan tampilkan pesan error
if (!$data) {
    die("Menu tidak ditemukan. 
    <a href='daftar_menu.php'>Kembali ke Menu</a>");
}

// Menyiapkan variabel error dan mengisi nilai awal dari data menu yang diambil dari database menu lama
$error      = "";
$nama       = $data["nama_menu"];
$kategori   = $data["kategori"];
$harga      = (string) $data["harga"];