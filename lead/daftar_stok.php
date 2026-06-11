<?php
include 'layout.php'; // Pastikan layout.php di-include
render_layout_start("Daftar Stok - CoffeeShop");

// Hitung metrik rangkuman dari database asli
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_stok   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(stok) as total FROM produk"))['total'] ?? 0;
$stok_menipis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok <= 10 AND stok > 0"))['total'];
$stok_habis   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok = 0"))['total'];

$inventory = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<style>
    .summary-boxes { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
    .box { flex: 1; min-width: 200px; padding: 20px; border-radius: 12px; color: white; text-align:center; }
    .box-total { background: #4d2b16; }
    .box-warning { background: #d3aa78; color: #2f180a; }
    .box-danger { background: #d9534f; }
    .box h3 { font-size: 13px; text-transform: uppercase; }
    .box p { font-size: 32px; font-weight: bold; margin-top: 5px; }
</style>

<h1>Manajemen Stok > Daftar Stok</h1>
<div class="summary-boxes">
    <div class="box box-total"><h3>TOTAL PRODUK</h3><p><?php echo $total_produk; ?></p></div>
    <div class="box box-total"><h3>TOTAL STOK</h3><p><?php echo $total_stok; ?></p></div>
    <div class="box box-warning"><h3>STOK MENIPIS</h3><p><?php echo $stok_menipis; ?></p></div>
    <div class="box box-danger"><h3>STOK HABIS</h3><p><?php echo $stok_habis; ?></p></div>
</div>

<table style="width:100%;">
    <thead>
        <tr>
            <th>NO</th><th>KODE</th><th>NAMA BARANG</th><th>KATEGORI</th><th>SATUAN</th><th>STOK</th><th>HARGA</th><th>KADALUARSA</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($inventory)): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['kode_barang'] ?? '-'; ?></td>
            <td><?php echo $row['nama_barang']; ?></td>
            <td><?php echo $row['kategori']; ?></td>
            <td><?php echo $row['satuan']; ?></td>
            <td style="font-weight:bold; color:<?php echo ($row['stok'] <= 5)?'red':'inherit'; ?>"><?php echo $row['stok']; ?></td>
            <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
            <td><?php echo $row['tgl_kadaluarsa'] ?? '-'; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php render_layout_end(); ?>