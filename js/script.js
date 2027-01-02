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

// Menghitung subtotal setiap baris dan total bayar keseluruhan
function hitungTotal() {
    var baris = document.querySelectorAll("#isi-pesanan tr");
    var total = 0;

    // Hitung subtotal tiap baris dan total keseluruhan
    for (var i = 0; i < baris.length; i++) {
        var pilih = baris[i].querySelector(".pilih-menu");
        var harga = 0;

        // Ambil harga dari atribut data-harga pada option yang dipilih
        if (pilih && pilih.selectedIndex >= 0) {
            harga = Number(pilih.options[pilih.selectedIndex].getAttribute("data-harga")) || 0;
        }
        var qty = Number(baris[i].querySelector(".qty").value) || 0;
        var sub = qty > 0 ? harga * qty : 0;

        baris[i].querySelector(".subtotal").textContent = "Rp " + sub.toLocaleString("id-ID");
        total = total + sub;
    }

    document.getElementById("total-bayar").textContent = "Rp " + total.toLocaleString("id-ID");
}

// Validasi form transaksi sebelum dikirim ke transaksi_proses.php
function cekTransaksi() {
    var nama = document.getElementById("nama_pelanggan").value.trim();
    if (nama == "") {
        alert("Nama pelanggan wajib diisi!");
        return false;
    }

    // Validasi setiap baris item pesanan
    var baris = document.querySelectorAll("#isi-pesanan tr");
    for (var i = 0; i < baris.length; i++) {
        var menu = baris[i].querySelector(".pilih-menu").value;
        var qty = Number(baris[i].querySelector(".qty").value);

        // Validasi menu dan jumlah
        if (menu == "") {
            alert("Menu pada baris ke-" + (i + 1) + " belum dipilih!");
            return false;
        }
        if (isNaN(qty) || qty <= 0) {
            alert("Jumlah pada baris ke-" + (i + 1) + " harus lebih dari 0!");
            return false;
        }
    }
    return true;
}
