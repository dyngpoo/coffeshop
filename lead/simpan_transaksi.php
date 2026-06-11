<?php
include_once 'layout.php';

// Logika Simpan ke Database (Sama dengan kasir/simpan_transaksi.php)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart'])) {
    $cartData           = json_decode($_POST['cart'] ?? '[]', true);
    $subtotal           = $_POST['subtotal'] ?? 0;
    $diskon             = $_POST['diskon'] ?? 0;
    $pajak              = $_POST['pajak'] ?? 0;
    $total_bayar        = $_POST['total_bayar'] ?? 0;
    $metode_pembayaran  = $_POST['metode_pembayaran'] ?? 'Tunai';
    $uang_bayar         = $_POST['uang_bayar'] ?? 0;
    $kembalian          = $_POST['kembalian'] ?? 0;
    $status_transaksi   = $_POST['status_transaksi'] ?? 'Pending';
    $nama_kasir         = $_SESSION['nama_lengkap'] ?? 'Lead CoffeeShop';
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

        if (!$stmtTrx) throw new Exception("Gagal menyimpan transaksi utama.");
        $id_trx_baru = mysqli_insert_id($koneksi);

        foreach ($cartData as $item) {
            $id_produk_item = $item['id'];
            $harga_satuan   = $item['price'];
            $qty_item       = $item['qty'];
            $subtotal_item  = $harga_satuan * $qty_item;

            $sqlKeranjang = "INSERT INTO keranjang (id_transaksi, id_produk, harga_satuan, qty, subtotal) VALUES (?, ?, ?, ?, ?)";
            execute_query($koneksi, $sqlKeranjang, [$id_trx_baru, $id_produk_item, $harga_satuan, $qty_item, $subtotal_item], "iiiis");
                
            $sqlStok = "UPDATE produk SET stok = stok - ? WHERE id_produk = ?";
            execute_query($koneksi, $sqlStok, [$qty_item, $id_produk_item], "ii");
        }

        mysqli_commit($koneksi);
        echo "<script>
                alert('Transaksi Berhasil Disimpan!');
                localStorage.removeItem('cart');
                localStorage.removeItem('pembayaran');
                window.location.href='cetak_struk.php?id_transaksi=" . $id_trx_baru . "';
              </script>";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo "<script>alert('Gagal: " . $e->getMessage() . "');</script>";
    }
}

render_layout_start("Simpan Transaksi - Lead");
?>

<style>
    .save-box {
        background-color: #fdf3e7;
        border-radius: 25px;
        padding: 35px;
        max-width: 600px;
        margin: 20px auto;
        border: 2px solid #d3aa78;
        text-align: center;
    }
    .save-box h2 { color: #3b2314; margin-bottom: 20px; }
    .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 16px; border-bottom: 1px solid #eadecc; padding-bottom: 5px; }
</style>

<div class="save-box">
    <h2>Konfirmasi Simpan Transaksi</h2>
    <div id="summary">
        <div class="info-row"><span>No. Transaksi</span><span id="viewNoTrx">TRX-<?php echo date('YmdHis'); ?></span></div>
        <div class="info-row"><span>Petugas</span><span><?php echo $nama_user; ?></span></div>
        <div class="info-row"><span>Total Item</span><span id="viewQty">0</span></div>
        <div class="info-row" style="font-weight: bold; font-size: 20px; border: none; margin-top: 20px;">
            <span>Total Bayar</span><span id="viewTotal">Rp 0</span>
        </div>
    </div>

    <form id="finalForm" method="POST">
        <input type="hidden" name="cart" id="hiddenCart">
        <input type="hidden" name="subtotal" id="hiddenSubtotal">
        <input type="hidden" name="diskon" id="hiddenDiskon">
        <input type="hidden" name="pajak" id="hiddenPajak">
        <input type="hidden" name="total_bayar" id="hiddenTotal">
        <input type="hidden" name="metode_pembayaran" id="hiddenMetode">
        <input type="hidden" name="uang_bayar" id="hiddenBayar">
        <input type="hidden" name="kembalian" id="hiddenKembalian">
        <input type="hidden" name="status_transaksi" value="Lunas">
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 18px; margin-top: 20px;">
            <i class="fa-solid fa-floppy-disk"></i> SIMPAN TRANSAKSI & CETAK STRUK
        </button>
    </form>
</div>

<script>
    const pembayaran = JSON.parse(localStorage.getItem("pembayaran")) || { subtotal: 0, total: 0, diskon: 0, pajak: 0, metode: 'Tunai', dibayar: 0, kembalian: 0 };
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    
    if (cart.length === 0) {
        alert("Keranjang kosong!");
        window.location.href = 'kasir.php';
    }

    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);

    document.getElementById('viewQty').textContent = totalQty;
    document.getElementById('viewTotal').textContent = "Rp " + pembayaran.total.toLocaleString('id-ID');
    
    // Fill hidden inputs
    document.getElementById('hiddenCart').value = JSON.stringify(cart);
    document.getElementById('hiddenSubtotal').value = pembayaran.subtotal;
    document.getElementById('hiddenDiskon').value = pembayaran.diskon;
    document.getElementById('hiddenPajak').value = pembayaran.pajak;
    document.getElementById('hiddenTotal').value = pembayaran.total;
    document.getElementById('hiddenMetode').value = pembayaran.metode;
    document.getElementById('hiddenBayar').value = pembayaran.dibayar;
    document.getElementById('hiddenKembalian').value = pembayaran.kembalian;
</script>

<?php render_layout_end(); ?>