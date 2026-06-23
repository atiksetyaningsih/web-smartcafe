<?php
include "proses/connect.php";
$today = date("Y-m-d");
$nama_cafe = "Smart Cafe"; // Ganti dengan nama cafe Anda

// Hitung jumlah pelanggan (berdasarkan jumlah pesanan unik)
$query_customer_count = mysqli_query($conn, "SELECT COUNT(DISTINCT nama_pelanggan) AS jumlah_pelanggan FROM tb_order WHERE DATE(waktu_order) = '$today'");
$data_customer_count = mysqli_fetch_assoc($query_customer_count);
$jumlah_pelanggan = $data_customer_count['jumlah_pelanggan'];

// Hitung total pemasukan
$query_total_income = mysqli_query($conn, "SELECT SUM(total_harga) AS total_pemasukan FROM tb_order WHERE DATE(waktu_order) = '$today'");
$data_total_income = mysqli_fetch_assoc($query_total_income);
$total_pemasukan = $data_total_income['total_pemasukan'] ?? 0;

// Data untuk grafik (penjualan harian dalam seminggu terakhir)
$query_sales_chart = mysqli_query($conn, "
    SELECT DATE(waktu_order) AS tanggal, SUM(total_harga) AS pemasukan
    FROM tb_order
    WHERE DATE(waktu_order) >= DATE_SUB('$today', INTERVAL 7 DAY)
    GROUP BY DATE(waktu_order)
    ORDER BY tanggal ASC
");
$sales_chart_data = [];
while ($row = mysqli_fetch_assoc($query_sales_chart)) {
    $sales_chart_data[] = $row;
}
?>

<div class="col-lg-9 mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Laporan Harian (<?php echo date("d-m-Y"); ?>)</h5>
        </div>
        <div class="card-body" id="report-content">
            <!-- Header Laporan -->
            <div class="text-center mb-4">
                <h3><?php echo $nama_cafe; ?></h3>
                <p>Laporan Harian - <?php echo date("d-m-Y"); ?></p>
            </div>

            <!-- Statistik Harian -->
            <div class="row text-center mb-4">
                <div class="col-md-6">
                    <div class="border p-3 rounded shadow-sm bg-light">
                        <h6 class="mb-2">Jumlah Pelanggan</h6>
                        <h3 class="text-primary"><?php echo $jumlah_pelanggan; ?></h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border p-3 rounded shadow-sm bg-light">
                        <h6 class="mb-2">Total Pemasukan</h6>
                        <h3 class="text-success">Rp <?php echo number_format($total_pemasukan, 2, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>

            <!-- Grafik Penjualan -->
            <div class="row mb-4">
                <div class="col">
                    <h6 class="text-center">Grafik Penjualan (7 Hari Terakhir)</h6>
                    <canvas id="salesChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data untuk grafik
    const salesData = <?php echo json_encode($sales_chart_data); ?>;
    const labels = salesData.map(data => data.tanggal);
    const data = salesData.map(data => data.pemasukan);

    // Konfigurasi grafik
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pemasukan (Rp)',
                data: data,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return 'Rp ' + tooltipItem.raw.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Pemasukan (Rp)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Fungsi untuk mencetak laporan
    function printReport() {
        const reportContent = document.getElementById('report-content').innerHTML;
        const originalContents = document.body.innerHTML;

        // Buat elemen HTML baru untuk grafik cetak
        const tempCanvas = document.createElement('canvas');
        tempCanvas.setAttribute('id', 'printChart');
        document.body.appendChild(tempCanvas);

        // Render ulang grafik ke dalam kanvas baru
        const tempCtx = tempCanvas.getContext('2d');
        new Chart(tempCtx, {
            type: 'line',
            data: salesChart.data,
            options: salesChart.options
        });

        // Tambahkan grafik ke laporan cetak
        setTimeout(() => {
            const printContents = `
                <div style="text-align: center; margin-bottom: 20px;">
                    <h3><?php echo $nama_cafe; ?></h3>
                    <p>Laporan Harian - <?php echo date("d-m-Y"); ?></p>
                </div>
                ${reportContent}
                <div style="text-align: center; margin-top: 20px;">
                    <h6>Grafik Penjualan (7 Hari Terakhir)</h6>
                    ${tempCanvas.outerHTML}
                </div>
            `;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;

            // Hapus kanvas sementara
            tempCanvas.remove();
            location.reload();
        }, 500); // Tunggu sebentar untuk memastikan grafik selesai dirender
    }
</script>
