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
/*
Nama : Tita Melda Safira
NIM : 250102095
Kelas : TI-2C
Fitur : Javascript Validasi Form Tambah Menu
*/

// Fungsi untuk memvalidasi input pada form tambah_menu.php sebelum dikirim ke server
function cekMenu() {
    // Mengambil nilai dari input nama menu lalu menghapus spasi di awal dan akhir
    var namaMenu = document.getElementById("nama_menu").value.trim();
    // Mengambil nilai dari dropdown kategori menu
    var kategori = document.getElementById("kategori").value;
    // Mengambil nilai dari input harga dan mengubahnya menjadi tipe Number/Angka
    var harga    = Number(document.getElementById("harga").value);

    // Jika nama menu kopi kosong, tampilkan alert/peringatan dan batalkan proses  engiriman pada form
    if (namaMenu == "") {
        alert("Nama menu kopi wajib diisi!");
        return false;
    }

    // Jika kategori menu kopi belum dipilih, tampilkan alert/peringatan dan tahan proses pengiriman pada form
    if (kategori == "") {
        alert("Kategori menu wajib dipilih!");
        return false;
    }

    // Jika harga menu kopi bukan angka atau kurang dari atau sama dengan 0, tampilkan alert/peringatan dan batalkan proses pengiriman pada form
    if (isNaN(harga) || harga <= 0) {
        alert("Harga harus berupa angka lebih dari 0!");
        return false;
    }

    // Jika semua validasi lolos, kembalikan nilai true untuk melanjutkan proses pengiriman pada form
    return true;
}

// Fitur Transaksi
