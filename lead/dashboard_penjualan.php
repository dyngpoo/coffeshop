<?php
include 'layout.php';

// Hitung metrik rangkuman dari database asli
$res_penjualan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM transaksi WHERE status_transaksi = 'Lunas'"));
$total_penjualan = $res_penjualan['total'] ?? 0;

$res_trx = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status_transaksi = 'Lunas'"));
$total_trx = $res_trx['total'] ?? 0;

$rata_rata = $total_trx > 0 ? $total_penjualan / $total_trx : 0;

$res_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(qty) as total FROM keranjang k JOIN transaksi t ON k.id_transaksi = t.id_transaksi WHERE t.status_transaksi = 'Lunas'"));
$total_produk_terjual = $res_produk['total'] ?? 0;

// Ambil data untuk grafik tren penjualan (7 hari terakhir)
$chart_query = mysqli_query($koneksi, "
    SELECT 
        t.tgl, 
        t.total_penjualan, 
        t.total_trx, 
        COALESCE(k.total_produk, 0) as total_produk
    FROM (
        SELECT DATE(tanggal) as tgl, SUM(total_bayar) as total_penjualan, COUNT(id_transaksi) as total_trx
        FROM transaksi WHERE status_transaksi = 'Lunas' GROUP BY DATE(tanggal)
    ) t
    LEFT JOIN (
        SELECT DATE(t2.tanggal) as tgl, SUM(k2.qty) as total_produk
        FROM keranjang k2 JOIN transaksi t2 ON k2.id_transaksi = t2.id_transaksi
        WHERE t2.status_transaksi = 'Lunas' GROUP BY DATE(t2.tanggal)
    ) k ON t.tgl = k.tgl
    ORDER BY t.tgl ASC 
    LIMIT 7
");

$labels = [];
$data_penjualan = [];
$data_trx = [];
$data_produk = [];
while ($row = mysqli_fetch_assoc($chart_query)) {
    $labels[] = date('d M', strtotime($row['tgl']));
    $data_penjualan[] = (int)$row['total_penjualan'];
    $data_trx[] = (int)$row['total_trx'];
    $data_produk[] = (int)$row['total_produk'];
}

// Ambil daftar transaksi terbaru
$recent_trx = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 10");

render_layout_start("Dashboard Penjualan - CoffeeShop");
?>

<!-- Memasukkan Chart.js dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h1>DASHBOARD PENJUALAN</h1>
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:30px;">
    <div style="background:#fff; padding:20px; border:1px solid #d3aa78; border-radius:15px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3>TOTAL PENJUALAN</h3>
        <p style="font-size:24px; font-weight:bold; color:#4d2b16;">Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?></p>
    </div>
    <div style="background:#fff; padding:20px; border:1px solid #d3aa78; border-radius:15px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3>TOTAL TRANSAKSI</h3>
        <p style="font-size:24px; font-weight:bold; color:#4d2b16;"><?php echo number_format($total_trx, 0, ',', '.'); ?></p>
    </div>
    <div style="background:#fff; padding:20px; border:1px solid #d3aa78; border-radius:15px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3>RATA-RATA TRANSAKSI</h3>
        <p style="font-size:24px; font-weight:bold; color:#4d2b16;">Rp <?php echo number_format($rata_rata, 0, ',', '.'); ?></p>
    </div>
    <div style="background:#fff; padding:20px; border:1px solid #d3aa78; border-radius:15px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3>PRODUK TERJUAL</h3>
        <p style="font-size:24px; font-weight:bold; color:#4d2b16;"><?php echo number_format($total_produk_terjual, 0, ',', '.'); ?></p>
    </div>
</div>

<!-- Bagian Grafik Visualisasi (3 Diagram) -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:20px; margin-bottom:30px;">
    <div style="background:#fff; padding:15px; border:1px solid #ddd; border-radius:12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <h4 style="font-size: 14px; margin-bottom: 10px; color: #555;">TREN PRODUK TERJUAL</h4>
        <div style="height: 180px;"><canvas id="chartProduk"></canvas></div>
    </div>
    
    <div style="background:#fff; padding:15px; border:1px solid #ddd; border-radius:12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <h4 style="font-size: 14px; margin-bottom: 10px; color: #555;">TREN TOTAL TRANSAKSI</h4>
        <div style="height: 180px;"><canvas id="chartTransaksi"></canvas></div>
    </div>

    <div style="background:#fff; padding:15px; border:1px solid #ddd; border-radius:12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <h4 style="font-size: 14px; margin-bottom: 10px; color: #555;">TREN TOTAL PENJUALAN</h4>
        <div style="height: 180px;"><canvas id="chartPenjualan"></canvas></div>
    </div>
</div>

<h3>Transaksi Terbaru</h3>
<table style="width:100%;">
    <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Waktu</th><th>Total</th><th>Pembayaran</th></tr></thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($recent_trx)): ?>
        <tr>
            <td><?php echo $row['no_transaksi']; ?></td>
            <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
            <td><?php echo date('H:i', strtotime($row['tanggal'])); ?></td>
            <td>Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
            <td><?php echo $row['metode_pembayaran']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
const commonOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        x: { grid: { display: false }, ticks: { font: { size: 10 } } },
        y: { beginAtZero: true, ticks: { font: { size: 10 } } }
    },
    elements: {
        line: {
            tension: 0.3,
            borderWidth: 2,
            segment: {
                borderColor: ctx => ctx.p0.parsed.y <= ctx.p1.parsed.y ? '#28a745' : '#dc3545',
            }
        },
        point: { radius: 3, hoverRadius: 5 }
    }
};

// Chart Produk Terjual
new Chart(document.getElementById('chartProduk'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{ data: <?php echo json_encode($data_produk); ?> }]
    },
    options: commonOptions
});

// Chart Total Transaksi
new Chart(document.getElementById('chartTransaksi'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{ data: <?php echo json_encode($data_trx); ?> }]
    },
    options: commonOptions
});

// Chart Total Penjualan
new Chart(document.getElementById('chartPenjualan'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{ data: <?php echo json_encode($data_penjualan); ?> }]
    },
    options: {
        ...commonOptions,
        scales: {
            ...commonOptions.scales,
            y: {
                ...commonOptions.scales.y,
                ticks: { 
                    ...commonOptions.scales.y.ticks,
                    callback: value => 'Rp' + value.toLocaleString('id-ID') 
                }
            }
        }
    }
});
</script>
<?php render_layout_end(); ?>