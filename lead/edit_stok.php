<?php
include 'layout.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = $_POST['id_produk'];
    $stok_baru = $_POST['stok'];
    $harga_baru= $_POST['harga_beli'];

    $sql = "UPDATE produk SET stok = ?, harga_beli = ? WHERE id_produk = ?";
    $stmt = execute_query($koneksi, $sql, [$stok_baru, $harga_baru, $id_produk], "iii");
    $update = $stmt ? mysqli_stmt_affected_rows($stmt) > 0 : false;

    if($update) {
        echo "<script>alert('Data Stok Berhasil Diperbarui!'); window.location='daftar_stok.php';</script>";
    }
}

$produk_opt = mysqli_query($koneksi, "SELECT id_produk, nama_barang, stok FROM produk");
render_layout_start("Edit Stok - CoffeeShop");
?>
<h1>Manajemen Stok > Edit Stok</h1>
<div style="max-width: 600px; background: #fff; padding: 25px; border: 1px solid #d3aa78; border-radius:15px;">
    <form action="" method="POST">
        <div class="form-group">
            <label>Pilih Produk</label>
            <select name="id_produk" class="form-control">
                <?php while($p = mysqli_fetch_assoc($produk_opt)): ?>
                <option value="<?php echo $p['id_produk']; ?>"><?php echo $p['nama_barang'] . " (Stok Sisa: " . $p['stok'] . ")"; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group"><label>Jumlah Stok Baru</label><input type="number" name="stok" class="form-control" required></div>
        <div class="form-group"><label>Harga Beli Baru</label><input type="number" name="harga_beli" class="form-control" required></div>
        <button type="submit" class="btn btn-primary">UPDATE STOK</button>
    </form>
</div>
<?php render_layout_end(); ?>