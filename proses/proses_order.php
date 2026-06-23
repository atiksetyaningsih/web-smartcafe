<?php
include "connect.php";

// Periksa apakah data diterima
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_meja = mysqli_real_escape_string($conn, $_POST['no_meja']);
    $menus = $_POST['menu']; // Array menu
    $quantities = $_POST['qty']; // Array jumlah

    // Periksa apakah array menu dan qty sesuai
    if (count($menus) === count($quantities)) {
        // Hitung total harga
        $total_harga = 0;
        foreach ($menus as $index => $menu_id) {
            // Ambil harga dan stok menu
            $query_menu = mysqli_query($conn, "SELECT harga, stock FROM tb_daftar_menu WHERE id = '$menu_id'");
            $menu = mysqli_fetch_assoc($query_menu);

            if ($menu) {
                $harga = $menu['harga'];
                $stock = $menu['stock'];
                $quantity = $quantities[$index];

                // Periksa apakah stok cukup
                if ($stock >= $quantity) {
                    $total_harga += $harga * $quantity;
                } else {
                    die("Stok untuk menu dengan ID $menu_id tidak cukup");
                }
            } else {
                die("Menu dengan ID $menu_id tidak ditemukan");
            }
        }

        // Generate kode order unik
        $kode_order = 'ORD-' . strtoupper(uniqid());

        // Simpan ke tabel order
        $query_order = "INSERT INTO tb_order (kode_order, nama_pelanggan, no_meja, total_harga, waktu_order, status_order) 
                        VALUES ('$kode_order','$nama_pelanggan', '$no_meja', '$total_harga', NOW(), 'Pending')";
        if (mysqli_query($conn, $query_order)) {
            $id_order = mysqli_insert_id($conn);

            // Simpan detail pesanan dan kurangi stok
            foreach ($menus as $index => $menu_id) {
                $quantity = $quantities[$index];

                // Simpan detail pesanan
                $query_detail = "INSERT INTO tb_order_detail (id_order, id_menu, qty) VALUES ('$id_order', '$menu_id', '$quantity')";
                mysqli_query($conn, $query_detail);

                // Kurangi stok menu
                $query_update_stock = "UPDATE tb_daftar_menu SET stock = stock - $quantity WHERE id = '$menu_id'";
                mysqli_query($conn, $query_update_stock);
            }

            // Redirect dengan pesan sukses
            header("Location: ../index.php?pesan=Pesanan berhasil dibuat");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Jumlah menu dan jumlah pesanan tidak sesuai.";
    }
} else {
    echo "Metode tidak valid.";
}
?>
