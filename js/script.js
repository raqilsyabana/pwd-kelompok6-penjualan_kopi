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

// Menambah 1 baris item pesanan ke tabel kasir
function tambahBaris() {
    var tbody = document.getElementById("isi-pesanan");
    var tr = document.createElement("tr");

    tr.innerHTML =
        '<td><select name="id_menu[]" class="pilih-menu" onchange="hitungTotal()"><option value="" data-harga="0">-- Pilih Menu --</option></select></td>' +
        '<td><select name="suhu[]"><option value="Ice">Ice</option><option value="Hot">Hot</option></select></td>' +
        '<td><select name="gula[]"><option value="Normal Sugar">Normal Sugar</option><option value="Less Sugar">Less Sugar</option><option value="No Sugar">No Sugar</option></select></td>' +
        '<td><input type="number" name="jumlah[]" class="qty" value="1" oninput="hitungTotal()"></td>' +
        '<td class="subtotal">Rp 0</td>' +
        '<td><button type="button" class="btn btn-merah" onclick="hapusBaris(this)">Hapus</button></td>';

    // Isi pilihan menu dari variabel dataMenu yang dikirim PHP
    var selectMenu = tr.querySelector(".pilih-menu");
    for (var i = 0; i < dataMenu.length; i++) {
        var opt = document.createElement("option");
        opt.value = dataMenu[i].id_menu;
        opt.setAttribute("data-harga", dataMenu[i].harga);
        opt.textContent = dataMenu[i].nama_menu + " (Rp " + Number(dataMenu[i].harga).toLocaleString("id-ID") + ")";
        selectMenu.appendChild(opt);
    }


    tbody.appendChild(tr);
    hitungTotal();
}

// Menghapus baris item pesanan (sisakan minimal 1 baris)
function hapusBaris(tombol) {
    var tbody = document.getElementById("isi-pesanan");
    if (tbody.rows.length <= 1) {
        alert("Minimal harus ada 1 item pesanan.");
        return;
    }
    tombol.closest("tr").remove();
    hitungTotal();
}
