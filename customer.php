<?php
include "proses/connect.php";

// Ambil data pesanan
$query_orders = mysqli_query($conn, "SELECT * FROM tb_order");
?>

<div class="col-lg-9 mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Pesanan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Kode Order</th>
                            <th>Nama Pelanggan</th>
                            <th>Nomor Meja</th>
                            <th>Total Harga</th>
                            <th>Waktu Order</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = mysqli_fetch_assoc($query_orders)) { ?>
                            <tr>
                                <td class="text-center"><?php echo $order['kode_order']; ?></td>
                                <td><?php echo htmlspecialchars($order['nama_pelanggan']); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($order['no_meja']); ?></td>
                                <td class="text-end">Rp <?php echo number_format($order['total_harga'], 2, ',', '.'); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($order['waktu_order']); ?></td>
                                <td class="text-center">
                                    <form action="proses/proses_update_status.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id_order" value="<?php echo $order['id_order']; ?>">
                                        <select name="status_order" class="form-select form-select-sm mb-2">
                                            <option value="Pending" <?php if ($order['status_order'] === 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Selesai" <?php if ($order['status_order'] === 'Selesai') echo 'selected'; ?>>Selesai</option>
                                        </select>
                                        <select name="metode_pembayaran" class="form-select form-select-sm mb-2" onchange="handlePaymentMethod(this, '<?php echo $order['id_order']; ?>')">
                                            <option value="Bayar di Tempat">Bayar di Tempat</option>
                                            <option value="QRIS">QRIS</option>
                                            <option value="Dana">Dana</option>
                                            <option value="Gopay">Gopay</option>
                                        </select>
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fa fa-check"></i> Update
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <a href="proses/cetak_struk.php?id_order=<?php echo $order['id_order']; ?>" 
                                       target="_blank" 
                                       class="btn btn-primary btn-sm">
                                       <i class="fa fa-print"></i> Cetak
                                    </a>
                                    <a href="proses/proses_hapus_pesanan.php?id_order=<?php echo $order['id_order']; ?>" 
                                       class="btn btn-danger btn-sm mt-1" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                       <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Pembayaran dengan QR -->
<div class="modal fade" id="paymentQRModal" tabindex="-1" aria-labelledby="paymentQRModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentQRModalLabel">Pembayaran QR</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h6>Scan QR Code untuk Pembayaran</h6>
                <img id="qrCodeImage" src="" alt="QR Code" style="max-width: 250px;" class="my-3">
                <p>Silakan scan menggunakan aplikasi e-wallet pilihan Anda.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function handlePaymentMethod(select, orderId) {
        if (select.value === "QRIS" || select.value === "Dana" || select.value === "Gopay") {
            const qrImagePath = `images/qr/${select.value.toLowerCase()}_qrcode.png`;
            const qrModal = new bootstrap.Modal(document.getElementById('paymentQRModal'));

            // Set QR Code Image
            document.getElementById('qrCodeImage').src = qrImagePath;

            // Tampilkan modal QR Code
            qrModal.show();
        }
    }
</script>
