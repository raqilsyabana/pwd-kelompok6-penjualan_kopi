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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Mengatur tampilan agar responsif di berbagai perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Kopi</title>
    <!-- Menghubungkan file CSS eksternal untuk mengatur tampilan halaman -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Membuat navigasi di atas halaman dengan nama brand, link ke halaman lain, dan menampilkan nama kasir yang sedang login -->
    <nav class="navbar">
        <span class="brand">KopiKita</span>
        <div class="nav-links">
            <a href="transaksi.php">Kasir</a>
            <a href="riwayat.php">Riwayat Transaksi</a>
            <!-- Class "aktif" digunakan untuk menandai halaman yang sedang aktif, dalam hal ini halaman daftar_menu.php -->
            <a href="daftar_menu.php" class="aktif">Daftar Menu Kopi</a>
            <!-- Menampilkan nama kasir yang sedang login dari session dengan aman menggunakan htmlspecialchars untuk mencegah XSS -->
            <span class="kasir"><?php echo htmlspecialchars($_SESSION["nama_kasir"]); ?></span>
            <!-- Tombol logout menggunakan method POST agar proses keluar lebih aman dan tidak bisa diakses langsung melalui URL -->
            <form class="inline" action="logout.php" method="POST">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <! -- Bagian header atas halaman yang menampilkan judul dan deskripsi halaman, serta tombol untuk menambahkan menu baru -->
        <div class="header-atas">
            <div>
                <h2>Daftar Menu Kopi</h2>
                <p class="deskripsi">Kelola daftar minuman, kategori, dan harga menu KopiKita.</p>
            </div>
        <a href="tambah_menu.php" class="btn btn-hijau">Tambah Menu</a>
    </div>

    <!-- Menampilkan pesan sukses atau gagal berdasarkan nilai status yang diterima dari URL (tambah, edit, atau hapus) -->
    <?php if ($status == "tambah") { ?>
        <p class="sukses">Data menu kopi berhasil ditambahkan.</p>
    <?php } elseif ($status == "edit") { ?>
        <p class="sukses">Data menu kopi berhasil diubah.</p>
    <?php } elseif ($status == "hapus") { ?>
        <p class="sukses">Data menu kopi berhasil dihapus.</p>
    <?php } elseif ($status == "gagal") { ?>
        <p class="gagal">Menu gagal dihapus karena kemungkinan sudah dipakai transaksi.</p>
    <?php } ?>