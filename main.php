<?php
session_start();

if (empty($_SESSION['username_smartcafe'])) {
    header('location:login.php');
    exit; // Make sure to exit after the redirect
}

include "proses/connect.php";

$stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username_smartcafe']); // Bind the session variable
$stmt->execute();
$result = $stmt->get_result();

// if ($result->num_rows > 0) {
//     $user = $result->fetch_assoc();
//     echo "Welcome, " . $user['username']; // Display the username
// } else {
//     echo "Error: User not found";
// }

$stmt->close();
$conn->close();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Smart Cafe - Aplikasi kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
    <!-- header -->
    <?php include "header.php"; ?>
<!-- end header -->
<div class="container-lg">
  <div class="row">
    <!-- Sidebar -->
    <?php include "sidebar.php"; ?>
    <!-- end sidebar -->
    <!-- content -->
    <?php 
    include "$page";
    ?>
    <!-- end content -->
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>