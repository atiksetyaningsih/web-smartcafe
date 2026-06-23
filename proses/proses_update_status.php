<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_order = (int)$_POST['id_order'];
    $status_order = mysqli_real_escape_string($conn, $_POST['status_order']);
    $metode_pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);

    $query_update = "UPDATE tb_order SET status_order = '$status_order', metode_pembayaran = '$metode_pembayaran' WHERE id_order = $id_order";
    if (mysqli_query($conn, $query_update)) {
        header("Location: ../index.php?pesan=Status berhasil diperbarui");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
