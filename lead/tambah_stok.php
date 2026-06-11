<?php
include 'layout.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $sat    = $_POST['satuan'];
    $stok   = $_POST['stok'];
    $harga  = $_POST['harga_beli'];
    $kode   = "C" . rand(100,999);

    $insert = mysqli_query($koneksi, "INSERT INTO produk (kode_barang, nama_barang, kategori, satuan, stok, harga_beli) VALUES ('$kode', '$nama', '$kat', '$sat', '$stok', '$harga')");
    if($insert) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='daftar_stok.php';</script>";
    }
}
render_layout_start("Tambah Stok - CoffeeShop");
?>
<h1>Manajemen Stok > Tambah Stok</h1>
<div style="max-width: 600px; background: #fff; padding: 25px; border: 1px solid #d3aa78; border-radius:15px;">
    <form action="" method="POST">
        <div class="form-group"><label>Nama Barang / Produk</label><input type="text" name="nama_barang" class="form-control" required></div>
        <div class="form-group"><label>Kategori</label>
            <select name="kategori" class="form-control">
                <option>Bahan Baku</option><option>Coffee</option><option>Non Coffee</option>
            </select>
        </div>
        <div class="form-group"><label>Satuan</label>
            <select name="satuan" class="form-control">
                <option>Liter</option><option>Kg</option><option>Pcs</option>
            </select>
        </div>
        <div class="form-group"><label>Jumlah Stok</label><input type="number" name="stok" class="form-control" required></div>
        <div class="form-group"><label>Harga Beli</label><input type="number" name="harga_beli" class="form-control" required></div>
        <button type="submit" class="btn btn-primary">SIMPAN PRODUK</button>
    </form>
</div>
<?php render_layout_end(); ?>