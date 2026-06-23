<?php
include "connect.php"; // Pastikan file ini terhubung dengan database Anda

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $menu_id = intval($_POST['menu_id']); // Mengamankan input dengan intval
    $stock_tambah = intval($_POST['stock_tambah']);

    // Validasi input
    if ($menu_id <= 0 || $stock_tambah <= 0) {
        echo "<script>alert('Data tidak valid!'); window.location.href='../index.php';</script>";
        exit;
    }

    // Query untuk menambahkan stok
    $query = "UPDATE tb_daftar_menu SET stock = stock + ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $stock_tambah, $menu_id);

    if ($stmt->execute()) {
        echo "<script>alert('Stok berhasil ditambahkan!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan stok!'); window.location.href='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Akses tidak valid!'); window.location.href='../index.php';</script>";
}
?>
