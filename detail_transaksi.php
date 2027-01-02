<?php
// Fitur Transaksi (Detail & Cetak Struk): menampilkan nota lengkap per transaksi
require_once "auth.php";
require_once "koneksi.php";

// Ambil ID transaksi dari query string
$id = (int) ($_GET["id"] ?? 0);
$status = $_GET["status"] ?? "";

// Validasi ID transaksi
if ($id <= 0) {
    die("ID transaksi tidak valid. <a href='riwayat.php'>Kembali ke Riwayat</a>");
}

// Query 1: ambil data utama transaksi dan nama kasir
$sql = "SELECT t.*, u.nama_kasir
        FROM transaksi t
        INNER JOIN users u ON t.id_user = u.id_user
        WHERE t.id_transaksi = ?";
$stmt = mysqli_prepare($koneksi, $sql);
// Cek apakah query berhasil
if (!$stmt) {
    die("Error query transaksi: " . mysqli_error($koneksi));
}

// Jalankan query untuk mengambil data transaksi
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil_trx = mysqli_stmt_get_result($stmt);
$trx = mysqli_fetch_assoc($hasil_trx);
mysqli_stmt_close($stmt);

// Jika transaksi tidak ditemukan, tampilkan pesan error
if (!$trx) {
    die("Transaksi tidak ditemukan. <a href='riwayat.php'>Kembali ke Riwayat</a>");
}

// Query 2: ambil semua item pesanan beserta nama menunya
$sql2 = "SELECT d.*, m.nama_menu
         FROM detail_transaksi d
         INNER JOIN menu_kopi m ON d.id_menu = m.id_menu
         WHERE d.id_transaksi = ?";
$stmt2 = mysqli_prepare($koneksi, $sql2);

// Cek apakah query berhasil
if (!$stmt2) {
    die("Error query detail transaksi: " . mysqli_error($koneksi));
}

// Jalankan query untuk mengambil detail transaksi
mysqli_stmt_bind_param($stmt2, "i", $id);
mysqli_stmt_execute($stmt2);
$detail = mysqli_stmt_get_result($stmt2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #<?php echo (int) $trx["id_transaksi"]; ?> - KopiKita</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Elemen dengan class no-print disembunyikan saat cetak struk -->
    <nav class="navbar no-print">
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

    <div class="container kecil struk">
        <?php if ($status == "sukses") { ?>
            <p class="sukses no-print">Transaksi berhasil disimpan.</p>
        <?php } ?>

        <div class="struk-header">
            <h2>KopiKita</h2>
            <p>Nota Penjualan #<?php echo (int) $trx["id_transaksi"]; ?></p>
        </div>

        <table class="info-table">
            <tr><td>Tanggal</td><td>: <?php echo date("d-m-Y H:i", strtotime($trx["tanggal"])); ?></td></tr>
            <tr><td>Pelanggan</td><td>: <b><?php echo htmlspecialchars($trx["nama_pelanggan"]); ?></b></td></tr>
            <tr><td>Kasir</td><td>: <?php echo htmlspecialchars($trx["nama_kasir"]); ?></td></tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <!-- Jika tidak ada item pesanan, tampilkan pesan kosong -->
                <?php if (mysqli_num_rows($detail) == 0) { ?>
                    <tr><td colspan="4" class="kosong">Rincian pesanan kosong.</td></tr>
                <?php } else {
                    while ($item = mysqli_fetch_assoc($detail)) {
                ?>
                    <tr>
                        <td>
                            <b><?php echo htmlspecialchars($item["nama_menu"]); ?></b><br>
                            <small class="opsi-teks"><?php echo htmlspecialchars($item["opsi_kopi"]); ?></small>
                        </td>
                        <td><?php echo (int) $item["jumlah"]; ?></td>
                        <td>Rp <?php echo number_format($item["harga_satuan"], 0, ",", "."); ?></td>
                        <td>Rp <?php echo number_format($item["subtotal"], 0, ",", "."); ?></td>
                    </tr>
                <?php }
                } ?>
                <tr class="total-row">
                    <td colspan="3"><b>Total Bayar</b></td>
                    <td><b>Rp <?php echo number_format($trx["total_harga"], 0, ",", "."); ?></b></td>
                </tr>
            </tbody>
        </table>

        <p class="struk-footer">Terima kasih sudah memesan di KopiKita!</p>

        <div class="form-aksi no-print">
            <button type="button" class="btn btn-utama" onclick="window.print()">Cetak Struk</button>
            <a href="transaksi.php" class="btn btn-abu">Transaksi Baru</a>
            <a href="riwayat.php" class="btn btn-abu">Kembali</a>
        </div>
    </div>
</body>
</html>