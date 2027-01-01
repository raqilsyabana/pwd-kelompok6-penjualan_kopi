// UMUM (dipakai untuk menu.php dan riwayat.php)
function konfirmasiHapus(nama) {
    return confirm("Yakin ingin menghapus " + nama + "?");
}

// Fitur Login
// Validasi form login sebelum dikirim ke proses_login.php
function cekLogin() {
    var username = document.getElementById("username").value.trim();
    var password = document.getElementById("password").value;

    // Validasi input kosong
    if (username == "" || password == "") {
        alert("Username dan password wajib diisi!");
        return false;
    }
    return true;
}

// Fitur CRUD untuk menu

// Fitur Transaksi
