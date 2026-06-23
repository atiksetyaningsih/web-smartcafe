<?php
include 'connect.php'; // Pastikan file connect.php ada di direktori yang benar

// Ambil data dari form
$name = isset($_POST['nama']) ? mysqli_real_escape_string($conn, $_POST['nama']) : '';
$username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
$level = isset($_POST['level']) ? mysqli_real_escape_string($conn, $_POST['level']) : '';
$no = isset($_POST['no']) ? mysqli_real_escape_string($conn, $_POST['no']) : '';
$alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (!empty($_POST['input_user_validate'])) {
    // Validasi input
    if (empty($name) || empty($username) || empty($level) || empty($no) || empty($alamat) || empty($password)) {
        echo '<script>alert("Semua field harus diisi!"); window.history.back();</script>';
        exit;
    }

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Query untuk menyimpan data
    $query = "INSERT INTO tb_user (nama, username, level, no, alamat, password) 
              VALUES ('$name', '$username', '$level', '$no', '$alamat', '$hashed_password')";

    if (mysqli_query($conn, $query)) {
        // Berhasil, redirect ke halaman User
        echo '<script>alert("Data berhasil disimpan!"); window.location="../User";</script>';
    } else {
        // Gagal, tampilkan error
        echo '<script>alert("Data gagal disimpan: ' . mysqli_error($conn) . '"); window.history.back();</script>';
    }
}
?>
