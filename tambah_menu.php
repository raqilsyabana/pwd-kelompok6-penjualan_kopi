<?php
/*
Nama  : Tita Melda Safira
NIM   : 250102095
Kelas : TI-2C
Fitur : Tambah Data Menu Kopi Bagian CREATE 
*/
// Memanggil file untuk mengecek login agar halaman tidak bisa diakses tanpa login dan yang sudah login bisa mengakses halaman ini
require_once "auth.php";
// Memanggil file koneksi agar halaman dapat terhubung ke database
require_once "koneksi.php";

// Menyiapkan variabel kosong untuk menampung pesan error dan nilai input dari form tambah menu
$error              = "";
$nama               = "";
$kategori           = "";
$harga              = "";

// Bagian ini akan dijalankan jika form di-submit menggunakan metode POST (tombol Simpan diklik)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil input dari form, menghapus spasi di awal dan akhir, dan memastikan tidak ada nilai kosong
    $nama       = trim($_POST["nama_menu"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga      = trim($_POST["harga"] ?? "");

    // Validasi agar tidak ada kolom yang kosong dan harga harus lebih dari 0, jika tidak valid maka tampilkan pesan error
    if ($nama == "" || $kategori == "" || (int) $harga <= 0) {
        $error = "Semua data menu wajib diisi dan harga lebih dari 0.";
    } else { 
        // Mengubah nilai harga menjadi bulat integer agar sesuai dengan tipe data di database
        $harga_angka = (int) $harga;
        // Query INSERT menggunakan prepared statement untuk menambahkan data menu kopi baru lebih aman dari serangan SQL Injection
        $sql = "INSERT INTO menu_kopi (nama_menu, kategori, harga) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if (!$stmt) {
            $error = "Gagal menyimpan: " . mysqli_error($koneksi);
        } else {
            // Mengikat parameter sesuai dengan tipe data (s untuk string, i untuk integer) agar aman dari SQL Injection
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $kategori, $harga_angka);

            // Jika data berhasil ditambahkan, pindah ke halaman daftar_menu.php dengan status tambah
            if(mysqli_stmt_execute($stmt)) {
                header("Location: daftar_menu.php?status=tambah");
                exit;
            }
            // Jika gagal, simpan pesan error dari statement ke variabel error dan tutup statement 
            $error = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

?>