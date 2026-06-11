<?php
include_once 'layout.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart'])) {
    $cartData           = json_decode($_POST['cart'] ?? '[]', true);
    $subtotal           = $_POST['subtotal'] ?? 0;
    $diskon             = $_POST['diskon'] ?? 0;
    $pajak              = $_POST['pajak'] ?? 0;
    $total_bayar        = $_POST['total_bayar'] ?? 0;
    $metode_pembayaran  = $_POST['metode_pembayaran'] ?? 'Tunai';
    $uang_bayar         = $_POST['uang_bayar'] ?? 0;
    $kembalian          = $_POST['kembalian'] ?? 0;
    $status_transaksi   = 'Lunas';
    $nama_kasir         = $_SESSION['nama_lengkap'] ?? 'Barista';
    $id_user            = $_SESSION['id_user'] ?? null;
    
    $no_trx = "TRX-" . date('YmdHis') . rand(100, 999);
    $tgl    = date('Y-m-d H:i:s');

    mysqli_begin_transaction($koneksi);
    try {
        $sqlTrx = "INSERT INTO transaksi (no_transaksi, id_user, nama_kasir, tanggal, subtotal, diskon, pajak, total_bayar, bayar, kembali, metode_pembayaran, status_transaksi) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtTrx = execute_query($koneksi, $sqlTrx, [
            $no_trx, $id_user, $nama_kasir, $tgl, $subtotal, $diskon, $pajak, $total_bayar, $uang_bayar, $kembalian, $metode_pembayaran, $status_transaksi
        ], "sisidiiiiiis");

        if (!$stmtTrx) throw new Exception("Gagal menyimpan transaksi.");
        $id_trx_baru = mysqli_insert_id($koneksi);

        foreach ($cartData as $item) {
            $id_produk_item = $item['id'];
            $harga_satuan   = $item['price'];
            $qty_item       = $item['qty'];
            $subtotal_item  = $harga_satuan * $qty_item;

            execute_query($koneksi, "INSERT INTO keranjang (id_transaksi, id_produk, harga_satuan, qty, subtotal) VALUES (?, ?, ?, ?, ?)", [$id_trx_baru, $id_produk_item, $harga_satuan, $qty_item, $subtotal_item], "iiiis");
            execute_query($koneksi, "UPDATE produk SET stok = stok - ? WHERE id_produk = ?", [$qty_item, $id_produk_item], "ii");
        }
        mysqli_commit($koneksi);
        echo "<script>alert('Transaksi Berhasil!'); localStorage.removeItem('cart'); localStorage.removeItem('pembayaran'); window.location.href='cetak_struk.php?id_transaksi=" . $id_trx_baru . "';</script>";
    } catch (Exception $e) {
        mysqli_rollback($koneksi); echo "<script>alert('Gagal: " . $e->getMessage() . "'); window.history.back();</script>";
    }
}

render_layout_start("Konfirmasi Simpan - CoffeeShop");
?>

<style>
    .save-box { background-color: #fdf3e7; border-radius: 25px; padding: 35px; max-width: 600px; margin: 20px auto; border: 2px solid #d3aa78; }
    .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eadecc; padding-bottom: 5px; }
</style>

<div class="save-box">
    <h2 style="text-align:center; margin-bottom:20px;">Konfirmasi Transaksi</h2>
    <div class="info-row"><span>No. Transaksi</span><span>TRX-<?= date('YmdHis') ?></span></div>
    <div class="info-row"><span>Barista</span><span><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span></div>
    <div class="info-row" style="font-weight: bold; font-size: 20px; margin-top: 20px;">
        <span>Total Bayar</span><span id="viewTotal">Rp 0</span>
    </div>

    <form method="POST">
        <input type="hidden" name="cart" id="hiddenCart">
        <input type="hidden" name="subtotal" id="hiddenSubtotal">
        <input type="hidden" name="diskon" id="hiddenDiskon">
        <input type="hidden" name="pajak" id="hiddenPajak">
        <input type="hidden" name="total_bayar" id="hiddenTotal">
        <input type="hidden" name="metode_pembayaran" id="hiddenMetode">
        <input type="hidden" name="uang_bayar" id="hiddenBayar">
        <input type="hidden" name="kembalian" id="hiddenKembalian">
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 18px; margin-top: 20px;">
            <i class="fa-solid fa-floppy-disk"></i> SIMPAN & CETAK STRUK
        </button>
    </form>
</div>

<script>
    const pay = JSON.parse(localStorage.getItem("pembayaran")) || { subtotal:0, total:0, diskon:0, pajak:0, metode:'Tunai', dibayar:0, kembalian:0 };
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    if(cart.length === 0) { alert("Keranjang kosong!"); window.location.href='dashboard.php'; }

    document.getElementById('viewTotal').textContent = "Rp " + pay.total.toLocaleString('id-ID');
    document.getElementById('hiddenCart').value = JSON.stringify(cart);
    document.getElementById('hiddenSubtotal').value = pay.subtotal;
    document.getElementById('hiddenDiskon').value = pay.diskon;
    document.getElementById('hiddenPajak').value = pay.pajak;
    document.getElementById('hiddenTotal').value = pay.total;
    document.getElementById('hiddenMetode').value = pay.metode;
    document.getElementById('hiddenBayar').value = pay.dibayar;
    document.getElementById('hiddenKembalian').value = pay.kembalian;
</script>

<?php render_layout_end(); ?>