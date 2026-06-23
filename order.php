<?php
include "proses/connect.php";

// Ambil data menu
$result = [];
$query = mysqli_query($conn, "SELECT * FROM tb_daftar_menu");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}
?>

<div class="col-lg-9 mt-2">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Input Pesanan</h5>
        </div>
        <div class="card-body">
            <form action="proses/proses_order.php" method="POST">
                <div class="mb-3">
                    <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" placeholder="Masukkan nama pelanggan" required>
                </div>
                <div class="mb-3">
                    <label for="no_meja" class="form-label">Nomor Meja</label>
                    <input type="text" class="form-control" id="no_meja" name="no_meja" placeholder="Masukkan nomor meja" required>
                </div>
                <div id="menu-container">
                    <div class="menu-item row gx-2 mb-3">
                        <div class="col-md-7">
                            <label for="menu" class="form-label">Menu</label>
                            <select name="menu[]" class="form-select" required>
                                <?php foreach ($result as $menu) { ?>
                                    <option value="<?php echo $menu['id']; ?>">
                                        <?php echo $menu['nama_menu'] . ' - Rp ' . number_format($menu['harga'], 2, ',', '.'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="qty" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" name="qty[]" placeholder="1" required min="1">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm w-100 remove-menu">Hapus</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" id="add-menu">Tambah Menu</button>
                    <button type="submit" class="btn btn-primary">Konfirmasi Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Tambah menu baru
    document.getElementById('add-menu').addEventListener('click', function () {
        const container = document.getElementById('menu-container');
        const newMenu = document.querySelector('.menu-item').cloneNode(true);
        newMenu.querySelector('select').value = '';
        newMenu.querySelector('input').value = '';
        container.appendChild(newMenu);
    });

    // Hapus menu
    document.getElementById('menu-container').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-menu')) {
            const menuItem = event.target.closest('.menu-item');
            if (document.querySelectorAll('.menu-item').length > 1) {
                menuItem.remove();
            } else {
                alert('Minimal harus ada satu menu.');
            }
        }
    });
</script>
