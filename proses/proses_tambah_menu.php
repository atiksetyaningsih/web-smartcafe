<?php
include "connect.php";

// Mendapatkan data dari form
$nama_menu = $_POST['nama_menu'];
$stock = $_POST['stock'];
$harga = $_POST['harga'];

// Menangani file gambar
$gambar_menu = $_FILES['gambar_menu']['name'];
$gambar_temp = $_FILES['gambar_menu']['tmp_name'];

// Mengganti spasi dengan underscore agar nama file lebih aman
$gambar_menu = str_replace(' ', '_', $gambar_menu);

// Menentukan path untuk menyimpan gambar
$gambar_path = "../uploads/" . $gambar_menu;

// Memeriksa apakah file gambar berhasil dipindahkan
if (move_uploaded_file($gambar_temp, $gambar_path)) {
    // Query untuk menyimpan data menu
    $query = "INSERT INTO tb_daftar_menu (nama_menu, gambar_menu, stock, harga) VALUES ('$nama_menu', '$gambar_menu', '$stock', '$harga')";
    if (mysqli_query($conn, $query)) {
        header("Location: ../menu"); // Refresh halaman setelah data berhasil disimpan
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Error uploading the file.";
}
?>
