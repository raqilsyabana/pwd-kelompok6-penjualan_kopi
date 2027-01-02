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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Mengatur tampilan agar responsif di berbagai perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Kopi</title>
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

    <div class="container-kecil">
        <h2>Tambah Menu Kopi</h2>
        <p class="deskripsi">Menambahkan menu kopi baru ke dalam daftar.</p>

        <!-- Menampilkan pesan error jika ada kesalahan input atau proses update data menu kopi gagal -->
        <?php if ($error != "") { ?>
            <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <!-- Form mengirim data kembali ke halaman ini dan menjalankan cekMenu() di JS untuk validasi sebelum submit -->
        <form method="POST" action="tambah_menu.php"
            onsubmit="return cekMenu()">
            <!-- Input nama menu kopi dengan menggunakan htmlspecialchars untuk menjaga agar teks tidak terbaca sebagai kode HTML -->
            <label for="nama_menu">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" 
            placeholder="Contoh: Kopi Susu Gula Aren" value="<?php echo htmlspecialchars($nama); ?>">

            <!-- Mengatur label dan dropdown untuk kategori menu kopi agar pengguna dapat memilih kategori yang sesuai secara otomatis menggunakan atribut selected -->
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <option value="">-- Pilih Kategori --</option>
                <option value="Signature" <?php if ($kategori == "Signature") 
                    echo "selected"; ?>>Signature</option>
                <option value="Espresso Based" <?php if ($kategori == "Espresso Based") 
                    echo "selected"; ?>>Espresso Based</option>
                <option value="Manual Brew" <?php if ($kategori == "Manual Brew") 
                    echo "selected"; ?>>Manual Brew</option>
            </select>

            <!-- Mengatur label dan input untuk harga menu kopi dengan tipe number agar hanya menerima angka -->
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" 
            placeholder="Contoh: 20000" value="<?php echo htmlspecialchars($harga); ?>">

            <!-- Tombol untuk menyimpan perubahan data menu kopi dan tombol untuk kembali ke halaman daftar menu kopi -->
            <div class="form-aksi">
                <button type="submit" name="simpan" class="btn btn-hijau">Simpan Menu</button>
                <a href="daftar_menu.php" class="btn btn-abu">Kembali</a>
            </div>
        </form>
    </div>

    <!-- Menghubungkan file JavaScript eksternal untuk menambahkan interaktivitas pada halaman, seperti fungsi validasi cekMenu -->
    <script src="js/script.js"></script>
</body>
</html>