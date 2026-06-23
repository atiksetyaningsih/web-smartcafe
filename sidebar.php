<?php
// session_start();

if (empty($_SESSION['username_smartcafe'])) {
    header('location:login.php');
    exit; // Pastikan untuk keluar setelah redirect
}

include "proses/connect.php";

$stmt = $conn->prepare("SELECT level FROM tb_user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username_smartcafe']); // Bind session variable
$stmt->execute();
$result = $stmt->get_result();

$level = 0; // Inisialisasi level

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $level = $user['level']; // Ambil level dari hasil query
} else {
    echo "Error: User not found";
}

$stmt->close();
$conn->close();
?>
<div class="col-lg-3">
    <nav class="navbar bg-body-tertiary navbar-expand-lg rounded-3 border mt-2">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="width: 200px;">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav flex-column nav-pills justify-content-end flex-grow-1">
          <li class="nav-item">
            <a class="nav-link ps-2 <?php echo ((isset($_GET['x']) && $_GET['x']=='Home') ||  !isset($_GET['x'])) ? "active link-light" : "link-dark" ; ?>" aria-current="page" href="Home"><i class="bi bi-house"></i> Dasboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='Order') ? "active link-light" : "link-dark" ; ?>" href="Order"><i class="bi bi-cart-check"></i> Order</a>
          </li>
          <li class="nav-item">
            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='Menu') ? "active link-light" : "link-dark" ; ?>" href="Menu"><i class="bi bi-cart-check"></i> Daftar Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='Customer') ? "active link-light" : "link-dark" ; ?>" href="Customer"><i class="bi bi-person-fill"></i> Customer</a>
          </li>
          <?php if ($level == 1): // Jika level adalah admin ?>
            <li class="nav-item">
              <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='User') ? "active link-light" : "link-dark" ; ?>" href="User"><i class="bi bi-clipboard2-check-fill"></i> User</a>
            </li>
            <li class="nav-item">
              <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='Report') ? "active link-light" : "link-dark" ; ?>" href="Report"><i class="bi bi-file-earmark-bar-graph-fill"></i> Report</a>
            </li>
            <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</nav>
    </div>