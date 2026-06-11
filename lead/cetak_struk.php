<?php
include_once 'layout.php';

// Ambil ID Transaksi dari URL
$id_transaksi = $_GET['id_transaksi'] ?? null;
$trx = null;
$items = [];

if ($id_transaksi) {
    // Ambil data transaksi utama
    $stmt = execute_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = ?", [$id_transaksi], "i");
    $res = mysqli_stmt_get_result($stmt);
    $trx = mysqli_fetch_assoc($res);

    if ($trx) {
        // Ambil detail item dari keranjang
        $stmt_items = execute_query($koneksi, "SELECT k.*, p.nama_barang FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_transaksi = ?", [$id_transaksi], "i");
        $res_items = mysqli_stmt_get_result($stmt_items);
        while ($row = mysqli_fetch_assoc($res_items)) {
            $items[] = $row;
        }
    }
}

render_layout_start("Cetak Struk - Lead");
?>

<style>
    .print-container { display: flex; gap: 30px; justify-content: center; align-items: flex-start; flex-wrap: wrap; }
    .receipt-paper { background-color: #fdf3e7; border-radius: 4px; padding: 25px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); color: #3b2314; font-size: 13px; width: 100%; max-width: 400px; }
    .receipt-header { text-align: center; margin-bottom: 20px; }
    .receipt-header img { width: 50px; margin-bottom: 5px; }
    .receipt-header h4 { font-size: 22px; font-weight: 700; margin-bottom: 2px; }
    .receipt-header p { font-size: 12px; font-style: italic; }
    .receipt-metadata { margin-bottom: 15px; line-height: 1.6; border-bottom: 1px dashed #3b2314; padding-bottom: 10px; }
    .receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .receipt-table th { border-bottom: 1px dashed #3b2314; padding: 8px 0; font-weight: 600; text-align: left; }
    .receipt-table td { padding: 8px 0; }
    .receipt-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
    .receipt-row.bold { font-weight: 700; font-size: 16px; margin-top: 5px; border-top: 1px dashed #3b2314; padding-top: 10px; }
    .receipt-footer { text-align: center; margin-top: 25px; font-weight: 600; border-top: 1px dashed #3b2314; padding-top: 15px; }
    
    .print-controls { background: #fff; padding: 25px; border-radius: 15px; border: 1px solid #d3aa78; width: 100%; max-width: 400px; }
    .no-data { text-align: center; padding: 50px; background: #fff; border-radius: 15px; border: 1px dashed #d3aa78; width: 100%; }

    /* CSS khusus Cetak */
    @media print {
        body * { visibility: hidden; }
        #receiptContent, #receiptContent * { visibility: visible; }
        #receiptContent { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none; padding: 0; }
        .sidebar, .topbar, .print-controls, h1, .no-data { display: none !important; }
        .content { margin-left: 0 !important; padding: 0 !important; }
    }
</style>

<h1>Cetak Struk Transaksi</h1>

<?php if (!$trx): ?>
    <div class="no-data">
        <i class="fa-solid fa-receipt fa-3x" style="color: #d3aa78; margin-bottom: 15px;"></i>
        <h3>Tidak Ada Transaksi Terpilih</h3>
        <p>Silakan pilih transaksi dari <a href="dashboard_penjualan.php">Dashboard Penjualan</a> untuk mencetak struk.</p>
    </div>
<?php else: ?>
    <div class="print-container">
        <div class="receipt-paper" id="receiptContent">
            <div class="receipt-header">
                <img src="../logo2.png" alt="Logo">
                <h4>CoffeeShop</h4>
                <p>Brew Your Moments</p>
            </div>
            
            <div class="receipt-metadata">
                <div class="receipt-row"><span>Tanggal</span><span>: <?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></span></div>
                <div class="receipt-row"><span>No. Transaksi</span><span>: <?= $trx['no_transaksi'] ?></span></div>
                <div class="receipt-row"><span>Kasir</span><span>: <?= htmlspecialchars($trx['nama_kasir']) ?></span></div>
            </div>
            
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td style="text-align: center;"><?= $item['qty'] ?></td>
                        <td style="text-align: right;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="receipt-row"><span>Subtotal</span><span>Rp <?= number_format($trx['subtotal'], 0, ',', '.') ?></span></div>
            <div class="receipt-row"><span>Diskon</span><span>- Rp <?= number_format($trx['diskon'], 0, ',', '.') ?></span></div>
            <div class="receipt-row"><span>Pajak</span><span>Rp <?= number_format($trx['pajak'], 0, ',', '.') ?></span></div>
            <div class="receipt-row bold"><span>TOTAL</span><span>Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></span></div>
            
            <div style="margin-top: 10px; border-top: 1px solid #eadecc; padding-top: 10px;">
                <div class="receipt-row"><span>Metode</span><span><?= $trx['metode_pembayaran'] ?></span></div>
                <div class="receipt-row"><span>Bayar</span><span>Rp <?= number_format($trx['bayar'], 0, ',', '.') ?></span></div>
                <div class="receipt-row"><span>Kembali</span><span>Rp <?= number_format($trx['kembali'], 0, ',', '.') ?></span></div>
            </div>
            
            <div class="receipt-footer">
                <p>Terima Kasih</p>
                <p>Selamat Menikmati Kopi Terbaik Kami!</p>
            </div>
        </div>

        <div class="print-controls">
            <h3 style="margin-bottom: 20px; border-bottom: 2px solid #d3aa78; padding-bottom: 10px;">Kontrol Cetak</h3>
            <div class="form-group">
                <label>Pilih Printer</label>
                <select class="form-control">
                    <option>Thermal POS-58</option>
                    <option>Epson TM-U220</option>
                    <option>System Default</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Salinan</label>
                <input type="number" class="form-control" value="1" min="1">
            </div>
            <button class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;" onclick="window.print()">
                <i class="fa-solid fa-print"></i> CETAK SEKARANG
            </button>
            <a href="dashboard_penjualan.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">
                KEMBALI KE LAPORAN
            </a>
        </div>
    </div>
<?php endif; ?>

<?php render_layout_end(); ?>