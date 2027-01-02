<?php
// Fitur Transaksi (Riwayat): menampilkan semua transaksi yang sudah tersimpan
require_once "auth.php";
require_once "koneksi.php";

// Ambil status dari query string untuk menampilkan pesan sukses/gagal
$status = $_GET["status"] ?? "";

// Gabungkan tabel transaksi dengan users agar nama kasir tampil
$sql = "SELECT t.id_transaksi, t.tanggal, t.nama_pelanggan, t.total_harga, u.nama_kasir
        FROM transaksi t
        INNER JOIN users u ON t.id_user = u.id_user
        ORDER BY t.id_transaksi DESC";
$hasil = mysqli_query($koneksi, $sql);

// Cek apakah query berhasil
if (!$hasil) {
    die("Gagal mengambil riwayat transaksi: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - KopiKita</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <span class="brand">KopiKita</span>
        <div class="nav-links">
            <a href="transaksi.php">Kasir</a>
            <a href="riwayat.php" class="active">Riwayat</a>
            <a href="daftar_menu.php">Menu Kopi</a>
            <span class="kasir-nama"><?php echo htmlspecialchars($_SESSION["nama_kasir"]); ?></span>
            <form class="inline" action="logout.php" method="post">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="header-atas">
            <div>
                <h2>Riwayat Transaksi</h2>
                <p class="deskripsi">Daftar nota penjualan yang sudah dicatat oleh kasir.</p>
            </div>
            <a href="transaksi.php" class="btn btn-utama">+ Transaksi Baru</a>
        </div>

        <?php if ($status == "hapus") { ?>
            <p class="sukses">Transaksi berhasil dihapus.</p>
        <?php } elseif ($status == "gagal") { ?>
            <p class="gagal">Transaksi gagal dihapus.</p>
        <?php } ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nota</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) == 0) { ?>
                        <tr>
                            <td colspan="6" class="kosong">Belum ada transaksi tercatat.</td>
                        </tr>
                    <?php } else {
                        while ($baris = mysqli_fetch_assoc($hasil)) {
                    ?>
                        <tr>
                            <td><b>#<?php echo (int) $baris["id_transaksi"]; ?></b></td>
                            <td><?php echo date("d-m-Y H:i", strtotime($baris["tanggal"])); ?></td>
                            <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
                            <td><?php echo htmlspecialchars($baris["nama_kasir"]); ?></td>
                            <td><b>Rp <?php echo number_format($baris["total_harga"], 0, ",", "."); ?></b></td>
                            <td class="kolom-aksi">
                                <a href="detail_transaksi.php?id=<?php echo (int) $baris["id_transaksi"]; ?>" class="btn btn-kuning">Detail</a>
                                <form action="hapus_transaksi.php" method="post" class="inline"
                                      data-nama="transaksi #<?php echo (int) $baris["id_transaksi"]; ?>"
                                      onsubmit="return konfirmasiHapus(this.dataset.nama)">
                                    <input type="hidden" name="id_transaksi" value="<?php echo (int) $baris["id_transaksi"]; ?>">
                                    <button type="submit" class="btn btn-merah">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
