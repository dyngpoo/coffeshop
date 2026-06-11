<?php
include_once 'layout.php';

$id_transaksi = $_GET['id_transaksi'] ?? null;
$trx = null; $items = [];

if ($id_transaksi) {
    $res = mysqli_stmt_get_result(execute_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = ?", [$id_transaksi], "i"));
    $trx = mysqli_fetch_assoc($res);
    if ($trx) {
        $res_items = mysqli_stmt_get_result(execute_query($koneksi, "SELECT k.*, p.nama_barang FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_transaksi = ?", [$id_transaksi], "i"));
        while ($row = mysqli_fetch_assoc($res_items)) $items[] = $row;
    }
}

render_layout_start("Cetak Struk - Barista");
?>

<style>
    .receipt-paper { background-color: #fdf3e7; padding: 25px; border-radius: 4px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); color: #3b2314; max-width: 400px; margin: auto; }
    .receipt-header { text-align: center; margin-bottom: 20px; }
    .receipt-metadata { margin-bottom: 15px; border-bottom: 1px dashed #3b2314; padding-bottom: 10px; }
    .receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .receipt-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
    @media print { .sidebar, .topbar, .btn-print-controls { display: none !important; } .content { margin-left: 0 !important; } }
</style>

<div class="receipt-paper" id="receiptContent">
    <div class="receipt-header">
        <img src="../logo2.png" width="50" alt="Logo">
        <h4>CoffeeShop</h4><p>Barista Edition</p>
    </div>
    <?php if ($trx): ?>
    <div class="receipt-metadata">
        <div class="receipt-row"><span>Tgl</span><span>: <?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></span></div>
        <div class="receipt-row"><span>No</span><span>: <?= $trx['no_transaksi'] ?></span></div>
    </div>
    <table class="receipt-table">
        <thead><tr style="border-bottom: 1px dashed #3b2314;"><th align="left">Item</th><th align="center">Qty</th><th align="right">Total</th></tr></thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr><td><?= htmlspecialchars($item['nama_barang']) ?></td><td align="center"><?= $item['qty'] ?></td><td align="right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="receipt-row"><span>Subtotal</span><span>Rp <?= number_format($trx['subtotal'], 0, ',', '.') ?></span></div>
    <div class="receipt-row"><span>Diskon</span><span>-Rp <?= number_format($trx['diskon'], 0, ',', '.') ?></span></div>
    <div class="receipt-row" style="font-weight:bold; font-size:16px;"><span>TOTAL</span><span>Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></span></div>
    <div class="receipt-row"><span>Bayar</span><span>Rp <?= number_format($trx['bayar'], 0, ',', '.') ?></span></div>
    <div class="receipt-row"><span>Kembali</span><span>Rp <?= number_format($trx['kembali'], 0, ',', '.') ?></span></div>
    <?php else: ?>
    <p align="center">Transaksi tidak ditemukan.</p>
    <?php endif; ?>
    <div style="text-align:center; margin-top:20px; font-weight:bold;">Terima Kasih!</div>
</div>

<div class="btn-print-controls" style="text-align:center; margin-top:20px;">
    <button class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>

<?php render_layout_end(); ?>