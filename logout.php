<?php
// logout.php - hapus session dan cookie, lalu redirect ke login.php
session_start();

// logout hanya boleh lewat POST dari tombol
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi.php");
    exit;
}

// kosongkan data session
$_SESSION = [];

// hapus cookie PHPSESSID di browser
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(), 
        "", 
        time() - 42000, // waktu kedaluwarsa di masa lalu
        $p["path"], // hapus cookie di path yang sama
        $p["domain"], // hapus cookie di domain yang sama
        $p["secure"], // hapus cookie hanya jika koneksi HTTPS
        $p["httponly"]); // hapus cookie hanya untuk HTTP (tidak bisa diakses JS)
}

// hancurkan session di server
session_destroy();

header("Location: login.php?status=logout");
exit;
