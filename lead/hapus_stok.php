<?php
include 'layout.php';

if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM produk WHERE id_produk = ?";
    $stmt = execute_query($koneksi, $sql, [$id], "i");
    
    echo "<script>alert('Produk berhasil dihapus!'); window.location='hapus_stok.php';</script>";
}

$produk_list = mysqli_query($koneksi, "SELECT * FROM produk");
render_layout_start("Hapus Stok - CoffeeShop");
?>
<h1>Manajemen Stok > Hapus Stok</h1>
<p style="color:red; margin-bottom:15px;">*Perhatian: Data produk yang telah dihapus tidak dapat dipulihkan kembali.</p>

<table style="width:100%;">
    <thead>
        <tr><th>NAMA BARANG</th><th>KATEGORI</th><th>STOK</th><th>HARGA</th><th>AKSI</th></tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($produk_list)): ?>
        <tr>
            <td><?php echo $row['nama_barang']; ?></td>
            <td><?php echo $row['kategori']; ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
            <td><a href="hapus_stok.php?delete_id=<?php echo $row['id_produk']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">HAPUS</a></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php render_layout_end(); ?>