<?php
include "connect.php"; // Pastikan koneksi database terhubung

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = intval($_POST['id']); // ID user (hidden input dari form)
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $level = intval($_POST['level']);
    $no = mysqli_real_escape_string($conn, trim($_POST['no']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));

    // Validasi input
    if (empty($id) || empty($nama) || empty($username) || empty($level) || empty($no) || empty($alamat)) {
        echo "<script>alert('Semua data harus diisi!'); window.location.href='../user.php';</script>";
        exit;
    }

    // Query untuk memperbarui data user
    $query = "UPDATE tb_user 
              SET nama = ?, username = ?, level = ?, no = ?, alamat = ? 
              WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssiisi', $nama, $username, $level, $no, $alamat, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data user berhasil diperbarui!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data user!'); window.location.href='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Akses tidak valid!'); window.location.href='../index.php';</script>";
}
?>
