<?php
// Fitur Login: halaman form login kasir
session_start();

// Jika sudah login langsung ke halaman transaksi
if (isset($_SESSION["user_id"])) {
    header("Location: transaksi.php");
    exit;
}

// Ambil pesan error sekali tampil dari proses_login.php
$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - KopiKita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>KopiKita</h1>
        <p class="subjudul">Sistem Kasir Kedai Kopi</p>

        <!-- Pesan notifikasi login, logout, atau belum login -->
        <?php if ($error != "") { ?>
            <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status == "logout") { ?>
            <p class="sukses">Anda berhasil logout.</p>
        <?php } elseif ($status == "harus_login") { ?>
            <p class="gagal">Silakan login terlebih dahulu.</p>
        <?php } ?>

        <!-- Validasi input login dijalankan lewat cekLogin() di script.js -->
        <form action="proses_login.php" method="post" onsubmit="return cekLogin()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" maxlength="50" autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" maxlength="100">

            <button type="submit" name="login" class="btn btn-utama full">Login</button>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
