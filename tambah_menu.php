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