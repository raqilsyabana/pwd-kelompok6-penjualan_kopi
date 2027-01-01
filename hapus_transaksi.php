<?php
// Fitur Transaksi (Delete): hapus transaksi (detail ikut terhapus karena ON DELETE CASCADE)
require_once "auth.php";
require_once "koneksi.php";

// Cek apakah request method POST, jika tidak redirect ke riwayat.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST["id_transaksi"] ?? 0);

    // Hapus transaksi dari tabel transaksi (detail_transaksi akan ikut terhapus karena ON DELETE CASCADE)
    if ($id > 0) {
        $sql = "DELETE FROM transaksi WHERE id_transaksi = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
                header("Location: riwayat.php?status=hapus");
                exit;
            }
        }
    }

    header("Location: riwayat.php?status=gagal");
    exit;
}

header("Location: riwayat.php");
exit;
