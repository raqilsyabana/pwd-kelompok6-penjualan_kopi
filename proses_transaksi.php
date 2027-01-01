<?php
// Fitur Transaksi: validasi pesanan dan simpan ke tabel transaksi + detail_transaksi
require_once "auth.php";
require_once "koneksi.php";

// Cek apakah request method POST, jika tidak redirect ke transaksi.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi.php");
    exit;
}

// Ambil data dari form
$nama = trim($_POST["nama_pelanggan"] ?? "");
$id_menu = $_POST["id_menu"] ?? [];
$suhu = $_POST["suhu"] ?? [];
$gula = $_POST["gula"] ?? [];
$jumlah = $_POST["jumlah"] ?? [];

// Validasi data input
if ($nama == "" || !is_array($id_menu) || count($id_menu) == 0) {
    die("Data pesanan belum lengkap. <a href='transaksi.php'>Kembali ke Kasir</a>");
}

// Ambil harga asli dari database supaya total tidak bisa diubah dari browser
$cek_harga = mysqli_prepare($koneksi, "SELECT harga FROM menu_kopi WHERE id_menu = ?");
if (!$cek_harga) {
    die("Error query menu: " . mysqli_error($koneksi));
}

// Inisialisasi array untuk menyimpan item pesanan
$items = [];
$total = 0;

// Loop untuk setiap item yang dipesan
for ($i = 0; $i < count($id_menu); $i++) {
    $id_m = (int) $id_menu[$i];
    $qty = (int) ($jumlah[$i] ?? 0);
    $s = $suhu[$i] ?? "Ice";
    $g = $gula[$i] ?? "Normal Sugar";

    // Amankan nilai pilihan suhu dan gula
    if ($s != "Ice" && $s != "Hot") {
        $s = "Ice";
    }
    if ($g != "Normal Sugar" && $g != "Less Sugar" && $g != "No Sugar") {
        $g = "Normal Sugar";
    }

    if ($id_m <= 0 || $qty <= 0) {
        die("Menu atau jumlah pada baris ke-" . ($i + 1) . " tidak valid. <a href='transaksi.php'>Kembali</a>");
    }

    // Ambil harga dari database
    mysqli_stmt_bind_param($cek_harga, "i", $id_m);
    mysqli_stmt_execute($cek_harga);
    $hasil_harga = mysqli_stmt_get_result($cek_harga);
    $baris = mysqli_fetch_assoc($hasil_harga);

    if (!$baris) {
        die("Menu pada baris ke-" . ($i + 1) . " tidak ditemukan. <a href='transaksi.php'>Kembali</a>");
    }

    $harga = (int) $baris["harga"];
    $subtotal = $harga * $qty;
    $total = $total + $subtotal;

    $items[] = [
        "id_menu" => $id_m,
        "opsi" => $s . ", " . $g,
        "jumlah" => $qty,
        "harga" => $harga,
        "subtotal" => $subtotal
    ];
}
mysqli_stmt_close($cek_harga);

// 1. Simpan header nota ke tabel transaksi (kolom total_harga)
$id_user = (int) $_SESSION["user_id"];
$sql = "INSERT INTO transaksi (id_user, nama_pelanggan, total_harga) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Error query transaksi: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "isi", $id_user, $nama, $total);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt) . " <a href='transaksi.php'>Kembali</a>");
}

$id_transaksi = (int) mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt);

// 2. Simpan setiap item ke tabel detail_transaksi
$sql2 = "INSERT INTO detail_transaksi (id_transaksi, id_menu, opsi_kopi, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
$stmt2 = mysqli_prepare($koneksi, $sql2);
if (!$stmt2) {
    $query = "DELETE FROM transaksi WHERE id_transaksi = " . $id_transaksi;
    mysqli_query($koneksi, $query);
    die("Error query detail transaksi: " . mysqli_error($koneksi));
}

// Loop untuk menyimpan setiap item ke detail_transaksi
foreach ($items as $it) {
    $m_id = $it["id_menu"];
    $opsi = $it["opsi"];
    $qty = $it["jumlah"];
    $hrg = $it["harga"];
    $sub = $it["subtotal"];

    mysqli_stmt_bind_param($stmt2, "iisiii", $id_transaksi, $m_id, $opsi, $qty, $hrg, $sub);
    if (!mysqli_stmt_execute($stmt2)) {
        $err = mysqli_stmt_error($stmt2);
        mysqli_stmt_close($stmt2);
        // Hapus header transaksi jika ada item yang gagal tersimpan
        $query2 = "DELETE FROM transaksi WHERE id_transaksi = " . $id_transaksi;
        mysqli_query($koneksi, $query2);
        die("Gagal menyimpan rincian pesanan: " . $err . " <a href='transaksi.php'>Kembali</a>");
    }
}
mysqli_stmt_close($stmt2);

header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=sukses");
exit;