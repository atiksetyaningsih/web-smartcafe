<?php
// session_start();

if (empty($_SESSION['username_smartcafe'])) {
    header('location:login.php');
    exit; // Pastikan untuk keluar setelah redirect
}

include "proses/connect.php";

$stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username_smartcafe']); // Bind session variable
$stmt->execute();
$result = $stmt->get_result();

$username = ''; // Inisialisasi variabel username

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $username = $user['username']; // Ambil username dari hasil query
} else {
    echo "Error: User not found";
}

$stmt->close();
$conn->close();
?>
<nav class="navbar navbar-expand navbar-dark bg-primary sticky-top">
  <div class="container-lg">
    <a class="navbar-brand" href="."><i class="bi bi-cup-hot"></i> Smart Cafe</a>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <?php echo htmlspecialchars($username); // Tampilkan username ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" 
              data-bs-target="#modalUbahPassword"><i class="bi bi-gear"></i> Password</a></li>
            <li><a class="dropdown-item" href="Logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Modal Ubah Password -->
<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-labelledby="ubahPasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ubahPasswordLabel">Ubah Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formUbahPassword" method="POST" action="proses/proses_ubah_password.php">
          <div class="mb-3">
            <label for="passwordLama" class="form-label">Password Lama</label>
            <input type="password" class="form-control" id="passwordLama" name="passwordLama" required>
          </div>
          <div class="mb-3">
            <label for="passwordBaru" class="form-label">Password Baru</label>
            <input type="password" class="form-control" id="passwordBaru" name="passwordBaru" required>
          </div>
          <div class="mb-3">
            <label for="konfirmasiPassword" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" id="konfirmasiPassword" name="konfirmasiPassword" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('formUbahPassword').addEventListener('submit', function(event) {
    const passwordBaru = document.getElementById('passwordBaru').value;
    const konfirmasiPassword = document.getElementById('konfirmasiPassword').value;

    if (passwordBaru !== konfirmasiPassword) {
        event.preventDefault();
        alert('Password baru dan konfirmasi password tidak cocok.');
    }
});
</script>

