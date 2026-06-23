<?php
include "connect.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus gambar terkait
    $query = $conn->prepare("SELECT gambar_menu FROM tb_daftar_menu WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $query->bind_result($gambar_menu);
    $query->fetch();
    $query->close();

    if (file_exists("../uploads/$gambar_menu")) {
        unlink("../uploads/$gambar_menu"); // Hapus file gambar
    }

    // Hapus menu dari database
    $stmt = $conn->prepare("DELETE FROM tb_daftar_menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: ../menu"); // Arahkan kembali ke halaman menu
    exit;
}
?>
