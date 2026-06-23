<?php
include "connect.php";

// Ambil ID order dari parameter URL
$id_order = (int)$_GET['id_order'];

// Periksa apakah ID order valid
if (!$id_order) {
    die("ID Order tidak valid.");
}

// Ambil data order
$query_order = mysqli_query($conn, "SELECT * FROM tb_order WHERE id_order = $id_order");
$order = mysqli_fetch_assoc($query_order);

// Periksa apakah data order ditemukan
if (!$order) {
    die("Data order tidak ditemukan.");
}

// Ambil detail pesanan
$query_details = mysqli_query($conn, "
    SELECT d.qty, m.nama_menu, m.harga 
    FROM tb_order_detail d
    JOIN tb_daftar_menu m ON d.id_menu = m.id
    WHERE d.id_order = $id_order
");

// Siapkan data untuk ditampilkan
$kode_order = $order['kode_order'];
$nama_pelanggan = $order['nama_pelanggan'];
$total_harga = $order['total_harga'];
$menus = []; // Array untuk menyimpan menu pesanan

while ($row = mysqli_fetch_assoc($query_details)) {
    $menus[] = $row;
}

// Nama dan lokasi kafe
$nama_kafe = "Smart Cafe";
$lokasi_kafe = "Fakultas Ilmu Komputer Universitas Duta Bangsa Surakarta, Jl. Bhayangkara No.55, Tipes, Kec. Serengan, Kota Surakarta, Jawa Tengah 57154";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        #struk-container {
            width: 50%;
            margin: 20px auto;
            text-align: center;
        }
        #struk {
            border: 1px solid #ddd;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 600px; /* Tinggi konsisten */
            overflow-y: auto; /* Gulir jika konten melebihi tinggi */
        }
        #struk h2, #struk h3 {
            margin-bottom: 5px;
        }
        #struk p {
            margin: 5px 0;
        }
        #struk table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        #struk table th, #struk table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        #struk table th {
            background-color: #f2f2f2;
        }
        #struk .text-end {
            text-align: right;
        }
        #struk .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #777;
        }
        #print-btn {
            margin: 20px auto;
            display: block;
            padding: 10px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 1em;
            border-radius: 5px;
        }
        #print-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    
<div id="struk-container">
    <div id="struk">
        <h2><?php echo htmlspecialchars($nama_kafe); ?></h2>
        <p><?php echo htmlspecialchars($lokasi_kafe); ?></p>
        <h3>Struk Pesanan</h3>
        <p><strong>Kode Order:</strong> <?php echo htmlspecialchars($kode_order); ?></p>
        <p><strong>Nama Pelanggan:</strong> <?php echo htmlspecialchars($nama_pelanggan); ?></p>
        <hr>
        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($menus as $menu) {
                    $nama_menu = $menu['nama_menu'];
                    $qty = $menu['qty'];
                    $harga = $menu['harga'];
                    $subtotal = $qty * $harga;
                    echo "<tr>
                            <td>" . htmlspecialchars($nama_menu) . "</td>
                            <td>" . htmlspecialchars($qty) . "</td>
                            <td>Rp " . number_format($subtotal, 2, ',', '.') . "</td>
                          </tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-end"><strong>Total</strong></td>
                    <td>Rp <?php echo number_format($total_harga, 2, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
        <div class="footer">
            Terima kasih telah berkunjung ke <?php echo htmlspecialchars($nama_kafe); ?>!<br>
            Kami tunggu kedatangan Anda kembali.
        </div>
    </div>
    <button id="print-btn" onclick="window.print()">Cetak Struk</button>
</div>

</body>
</html>
