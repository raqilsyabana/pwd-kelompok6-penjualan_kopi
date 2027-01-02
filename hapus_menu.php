<?php
/*
Nama : Tita Melda Safira
NIM : 250102095
Kelas : TI-2C
Fitur : Menghapus Data Menu Kopi Bagian DELETE dari request POST berdasarkan ID menu yang dipilih.
*/
// Memanggil file untuk mengecek login agar halaman tidak bisa diakses tanpa login
// penghapusan hanya dapat dilakukan oleh pengguna (kasir) yang sudah login
require_once "auth.php";
// Memanggil file koneksi agar halaman dapat terhubung ke database
require_once "koneksi.php";

// Memastikan proses hapus hanya dapat dilakukan melalui metode POST
// jika tidak maka langsung diarahkan ke halaman daftar_menu.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil nilai id_menu dari form POST, dipastikan berupa angka, jika tidak ada diisi 0
    $id = (int) ($_POST["id_menu"] ?? 0);
    // Hanya menjalankan query hapus jika id_menu valid (lebih dari 0)
    if ($id > 0) {
        // Menyiapkan query SQL untuk menghapus data menu kopi berdasarkan id_menu yang diberikan
        // menggunakan prepared statement untuk mencegah SQL Injection
        $sql = "DELETE FROM menu_kopi WHERE id_menu = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            // Mengisi tanda tanya (?) dalam query dengan nilai $id bertipe integer (i), mengeksekusi query
            mysqli_stmt_bind_param($stmt, "i", $id);
            // Mengecek apakah query berhasil dijalankan dan ada baris yang terhapus
            // jika ya maka redirect ke daftar_menu.php dengan status hapus
            if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) >0) {
                header("Location: daftar_menu.php?status=hapus");
                exit;
            }
        }
    }

    // Jika ID menu tidak valid atau query gagal dijalankan, redirect/kembali ke daftar_menu.php dengan status gagal
    header("Location: daftar_menu.php?status=gagal");
    exit;
}

// Jika halaman ini diakses langsung melalui URL tanpa POST, langsung redirect/kembali ke daftar_menu.php
header("Location: daftar_menu.php");
exit;