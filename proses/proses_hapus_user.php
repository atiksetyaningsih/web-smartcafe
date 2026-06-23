<?php
include "connect.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM tb_user WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: ../index.php?page=user&status=success");
    } else {
        header("Location: ../index.php?page=user&status=error");
    }
} else {
    header("Location: ../index.php?page=user");
}
?>
