<?php
include "connect.php";

if (isset($_GET['id_order'])) {
    $id_order = mysqli_real_escape_string($conn, $_GET['id_order']);
    
    // Hapus data pesanan
    $query_delete_order = "DELETE FROM tb_order WHERE id_order = '$id_order'";
    if (mysqli_query($conn, $query_delete_order)) {
        header("Location: ../index.php?pesan=Pesanan berhasil dihapus");
    } else {
        echo "Gagal menghapus pesanan: " . mysqli_error($conn);
    }
}
?>
