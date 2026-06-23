<?php
include "proses/connect.php";

$result = [];

// Ambil data user
$query = mysqli_query($conn, "SELECT * FROM tb_user");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}
?>

<div class="col-lg-9 mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Halaman User</h5>
        </div>
        <div class="card-body">
            <!-- Tombol Tambah User -->
            <div class="row mb-3">
                <div class="col d-flex justify-content-between">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser">Tambah User</button>
                </div>
            </div>

            <!-- Modal Tambah User -->
            <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTambahUserLabel">Tambah User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_input_user.php" method="POST" class="needs-validation" novalidate>
                                <!-- Form Tambah User -->
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="nama" placeholder="Nama" name="nama" required>
                                            <label for="nama">Nama</label>
                                            <div class="invalid-feedback">Nama tidak boleh kosong.</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control" id="username" placeholder="Username" name="username" required>
                                            <label for="username">Username</label>
                                            <div class="invalid-feedback">Username tidak boleh kosong.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="level" name="level" required>
                                                <option value="" hidden>Pilih Level</option>
                                                <option value="1">Owner / Admin</option>
                                                <option value="2">Kasir</option>
                                                <option value="3">Pelayan</option>
                                                <option value="4">Dapur</option>
                                            </select>
                                            <label for="level">Level</label>
                                            <div class="invalid-feedback">Pilih level.</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="no" placeholder="No HP" name="no" required>
                                            <label for="no">No HP</label>
                                            <div class="invalid-feedback">No HP tidak boleh kosong.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
                                    <label for="password">Password</label>
                                    <div class="invalid-feedback">Password tidak boleh kosong.</div>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="alamat" placeholder="Alamat" name="alamat" required></textarea>
                                    <label for="alamat">Alamat</label>
                                    <div class="invalid-feedback">Alamat tidak boleh kosong.</div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel User -->
            <?php if (empty($result)) { ?>
                <p class="text-center">Data tidak ada.</p>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                                $levelDescriptions = [
                                    1 => "Owner / Admin",
                                    2 => "Kasir",
                                    3 => "Pelayan",
                                    4 => "Dapur"
                                ];
                                $levelText = $levelDescriptions[$row['level']] ?? "Tidak Diketahui";
                            ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo $levelText; ?></td>
                                    <td><?php echo htmlspecialchars($row['no']); ?></td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditUser-<?php echo $row['id']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <button class="btn btn-danger btn-sm" onclick="hapusUser(<?php echo $row['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Edit User -->
                                <div class="modal fade" id="modalEditUser-<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="proses/proses_edit_user.php" method="POST" class="needs-validation" novalidate>
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="nama-<?php echo $row['id']; ?>" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                                                        <label for="nama-<?php echo $row['id']; ?>">Nama</label>
                                                        <div class="invalid-feedback">Nama tidak boleh kosong.</div>
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <input type="email" class="form-control" id="username-<?php echo $row['id']; ?>" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                                                        <label for="username-<?php echo $row['id']; ?>">Username</label>
                                                        <div class="invalid-feedback">Username tidak boleh kosong.</div>
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" name="level" required>
                                                            <option value="1" <?php echo $row['level'] == 1 ? "selected" : ""; ?>>Owner / Admin</option>
                                                            <option value="2" <?php echo $row['level'] == 2 ? "selected" : ""; ?>>Kasir</option>
                                                            <option value="3" <?php echo $row['level'] == 3 ? "selected" : ""; ?>>Pelayan</option>
                                                            <option value="4" <?php echo $row['level'] == 4 ? "selected" : ""; ?>>Dapur</option>
                                                        </select>
                                                        <label>Level</label>
                                                        <div class="invalid-feedback">Pilih level.</div>
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" name="no" value="<?php echo htmlspecialchars($row['no']); ?>" required>
                                                        <label>No HP</label>
                                                        <div class="invalid-feedback">No HP tidak boleh kosong.</div>
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <textarea class="form-control" name="alamat" required><?php echo htmlspecialchars($row['alamat']); ?></textarea>
                                                        <label>Alamat</label>
                                                        <div class="invalid-feedback">Alamat tidak boleh kosong.</div>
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
                                <!-- End Modal Edit -->
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    function hapusUser(id) {
        if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
            window.location.href = `proses/proses_hapus_user.php?id=${id}`;
        }
    }

    // Aktifkan validasi form Bootstrap
    (function () {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
