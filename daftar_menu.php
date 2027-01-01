<?php
/*
Nama : Tita Melda Safira
NIM : 250102095
Kelas : TI-2C
Fitur : Menampilkan Daftar Menu Kopi Bagian READ
*/
// Memanggil file untuk mengecek login agar halaman tidak bisa diakses tanpa login
require_once "auth.php";
// Memanggil file koneksi agar halaman dapat terhubung ke database
require_once "koneksi.php";

// Mengambil nilai status dari URL untuk menampilkan pesan sukses, jika tidak ada diisi kosong
$status = $_GET["status"] ?? "";
// Mengambil semua data menu kopi dari tabel menu_kopi di database 
// mengurutkannya berdasarkan id_menu secara menurun/terbaru (DESC)
$sql = "SELECT * FROM menu_kopi ORDER BY id_menu DESC";
$hasil = mysqli_query($koneksi, $sql);

// Jika query gagal dijalankan, hentikan eksekusi dan tampilkan pesan error
if (!$hasil) {
    die("Gagal mengambil data menu: ". 
    mysqli_error($koneksi));
}
?>