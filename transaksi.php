<?php
// Fitur Transaksi: halaman kasir untuk input pesanan kopi (bisa banyak item)

/* Nama : Muhammad Parsa Ramadhan
   NIM  : 250102084
*/

require_once "auth.php";
require_once "koneksi.php";

// Ambil daftar menu kopi dari database
$sql = "SELECT id_menu, nama_menu, harga FROM menu_kopi ORDER BY nama_menu ASC";
$hasil = mysqli_query($koneksi, $sql);

// Cek apakah query berhasil
if (!$hasil) {
    die("Gagal mengambil daftar menu: " . mysqli_error($koneksi));
}

// Buat array menu untuk dikirim ke JavaScript
$menu = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    // Ubah angka jadi integer agar rapi di json_encode
    $menu[] = [
        "id_menu" => (int) $baris["id_menu"],
        "nama_menu" => $baris["nama_menu"],
        "harga" => (int) $baris["harga"]
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - KopiKita</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <span class="brand">KopiKita</span>
        <div class="nav-links">
            <a href="transaksi.php" class="active">Kasir</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="daftar_menu.php">Menu Kopi</a>
            <span class="kasir-nama"><?php echo htmlspecialchars($_SESSION["nama_kasir"]); ?></span>
            <form class="inline" action="logout.php" method="post">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h2>Input Transaksi</h2>
        <p class="deskripsi">Masukkan nama pelanggan dan tambahkan item kopi yang dipesan.</p>

        <?php if (empty($menu)) { ?>
            <p class="gagal">Belum ada menu kopi. Tambahkan dulu di halaman 
                <a href="tambah_menu.php">Menu Kopi</a>.
            </p>
        <?php } else { ?>
            <form action="proses_transaksi.php" method="post" onsubmit="return cekTransaksi()">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Contoh: Raqil">

                <h3>Daftar Pesanan</h3>
                <div class="table-wrap">
                    <table id="tabel-pesanan" data-menu="<?php echo htmlspecialchars(json_encode($menu), ENT_QUOTES, 'UTF-8'); ?>">
                        <thead>
                            <tr>
                                <th>Menu Kopi</th>
                                <th>Suhu</th>
                                <th>Gula</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <!-- Baris item dibuat dan ditambah lewat script.js -->
                        <tbody id="isi-pesanan"></tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-abu" onclick="tambahBaris()">+ Tambah Item</button>

                <div class="total-box">
                    <span>Total Bayar</span>
                    <strong id="total-bayar">Rp 0</strong>
                </div>

                <button type="submit" class="btn btn-utama">Simpan Transaksi</button>
            </form>
        <?php } ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
