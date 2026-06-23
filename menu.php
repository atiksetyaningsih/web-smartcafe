<?php
include "proses/connect.php";

// Ambil data menu
$result = [];
$query = mysqli_query($conn, "SELECT * FROM tb_daftar_menu");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}
?>

<div class="col-lg-9 mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Menu</h5>
        </div>
        <div class="card-body">
            <!-- Tombol Tambah Menu -->
            <div class="row mb-3">
                <div class="col d-flex justify-content-between">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">Tambah Menu</button>
                    <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambahStock">Tambah Stok</button>
                </div>
            </div>

            <!-- Modal Tambah Menu -->
            <div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-labelledby="modalTambahMenuLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTambahMenuLabel">Tambah Menu Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_tambah_menu.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="nama_menu" class="form-label">Nama Menu</label>
                                    <input type="text" class="form-control" id="nama_menu" name="nama_menu" required>
                                    <div class="invalid-feedback">Nama menu tidak boleh kosong.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="gambar_menu" class="form-label">Gambar Menu</label>
                                    <input type="file" class="form-control" id="gambar_menu" name="gambar_menu" accept="image/*" required>
                                    <div class="invalid-feedback">Pilih gambar menu.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stock" name="stock" required>
                                    <div class="invalid-feedback">Stok tidak boleh kosong.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga</label>
                                    <input type="number" class="form-control" id="harga" name="harga" step="0.01" required>
                                    <div class="invalid-feedback">Harga tidak boleh kosong.</div>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Tambah Stock -->
            <div class="modal fade" id="modalTambahStock" tabindex="-1" aria-labelledby="modalTambahStockLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTambahStockLabel">Tambah Stok Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="proses/proses_tambah_stock.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="menu_id" class="form-label">Pilih Menu</label>
                                    <select name="menu_id" id="menu_id" class="form-select" required>
                                        <option value="" disabled selected>Pilih menu</option>
                                        <?php foreach ($result as $menu) { ?>
                                            <option value="<?php echo $menu['id']; ?>">
                                                <?php echo $menu['nama_menu']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <div class="invalid-feedback">Pilih menu untuk menambah stok.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="stock_tambah" class="form-label">Jumlah Stok</label>
                                    <input type="number" class="form-control" id="stock_tambah" name="stock_tambah" min="1" required>
                                    <div class="invalid-feedback">Jumlah stok tidak boleh kosong.</div>
                                </div>
                                <button type="submit" class="btn btn-primary">Tambah Stok</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar Menu -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Menu</th>
                            <th scope="col">Gambar</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result as $row) {
                        ?>
                            <tr>
                                <th scope="row"><?php echo $no++; ?></th>
                                <td><?php echo htmlspecialchars($row['nama_menu']); ?></td>
                                <td><img src="uploads/<?php echo htmlspecialchars($row['gambar_menu']); ?>" alt="Gambar Menu" style="width: 100px; height: auto;"></td>
                                <td><?php echo $row['stock']; ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 2, ',', '.'); ?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm" onclick="hapusMenu(<?php echo $row['id']; ?>)">Hapus</button>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    // Bootstrap validation
    (function () {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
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

    function hapusMenu(id) {
        if (confirm("Apakah Anda yakin ingin menghapus menu ini?")) {
            window.location.href = `proses/proses_hapus_menu.php?id=${id}`;
        }
    }
</script>
