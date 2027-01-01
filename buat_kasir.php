<?php

require_once 'koneksi.php';

$username     = "kasir";
$password     = "kasir123";
$nama_kasir   = "Raqil";

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, nama_kasir) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_kasir);

if (mysqli_stmt_execute($stmt)){
    echo "User : '" . htmlspecialchars($username) . "' berhasil dibuat"; 
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}