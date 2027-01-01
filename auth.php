<?php
// Fitur Login: penjaga halaman agar wajib login sebelum mengakses kasir, riwayat, dan menu
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika user_id tidak ada di session, redirect ke login.php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?status=harus_login");
    exit;
}