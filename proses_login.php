<?php
// Fitur Login: memverifikasi username dan password dari tabel users
session_start();
require_once "koneksi.php";

// Hanya boleh lewat POST dari form login
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// Ambil input form (password tidak di-trim agar spasi tetap dihitung)
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

// Validasi input kosong
if ($username == "" || $password == "") {
    $_SESSION["login_error"] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

// Cari data kasir berdasarkan username
$sql = "SELECT id_user, username, password, nama_kasir FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    // Tampilkan error asli jika struktur database/tabel tidak cocok
    $_SESSION["login_error"] = "Error database: " . mysqli_error($koneksi);
    header("Location: login.php");
    exit;
}

// Bind parameter dan eksekusi query
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

// Cocokkan password input dengan hash di database
if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $user["id_user"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_kasir"] = $user["nama_kasir"];
    header("Location: transaksi.php");
    exit;
}

// Pesan error umum jika username tidak ditemukan atau password salah
$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;
