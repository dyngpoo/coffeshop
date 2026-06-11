<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Hubungkan ke file koneksi database jika ada
if (file_exists('../koneksi.php')) {
    include '../koneksi.php';
} elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . '/desktop_kasir/koneksi.php')) {
    include $_SERVER['DOCUMENT_ROOT'] . '/desktop_kasir/koneksi.php';
}

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

include 'layout.php';
render_layout_start("Keranjang Belanja - CoffeeShop");
?>

<style>
/* LAYOUT 2 KOLOM (PRODUK & KERANJANG) */
.pos-layout { display: flex; gap: 25px; margin-bottom: 30px; align-items: flex-start; flex-wrap: wrap; }
.left-products { flex: 1.6; min-width: 0; }
.right-cart { width: 100%; background: #fffcf7; border: 2px solid #d3aa78; border-radius: 20px; padding: 25px; flex-shrink: 0; position: sticky; top: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

/* PANEL KERANJANG */
.cart-header { font-size: 18px; font-weight: 700; color: #4d2b16; border-bottom: 2px dashed #d3aa78; padding-bottom: 10px; margin-bottom: 15px; text-transform: uppercase; }
.cart-items-list { max-height: 300px; overflow-y: auto; margin-bottom: 15px; padding-right: 5px; }
.cart-item { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 10px 12px; border-radius: 12px; border: 1px solid #eadecc; margin-bottom: 8px; }
.cart-item-info h5 { font-size: 14px; color: #3b2314; font-weight: 600; }
.cart-item-info span { font-size: 12px; color: #7a6354; }
.cart-qty-control { display: flex; align-items: center; gap: 8px; }
.cart-qty-control button { background: #4d2b16; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; font-weight: bold; }
.cart-qty-control span { font-size: 14px; font-weight: 600; }

.cart-summary { border-top: 2px dashed #d3aa78; padding-top: 12px; margin-top: 10px; }
.summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 14px; color: #555; }
.summary-row input.input-diskon { width: 100px; padding: 4px 8px; border: 1px solid #d3aa78; border-radius: 6px; text-align: right; font-weight: 600; }
.summary-row.total-row { font-size: 18px; font-weight: 700; color: #4d2b16; margin-top: 5px; }
.discount-controls { display: flex; flex-direction: column; gap: 5px; align-items: flex-end; }
.discount-controls select, .discount-controls input { width: 130px; padding: 4px 8px; border: 1px solid #d3aa78; border-radius: 6px; text-align: right; font-weight: 600; font-size: 13px; }

/* METODE PEMBAYARAN KASIR */
.payment-section { margin-top: 15px; border-top: 1px solid #eadecc; padding-top: 12px; }
.payment-section label { font-size: 13px; font-weight: 600; color: #4d2b16; display: block; margin-bottom: 5px; }
.payment-select { width: 100%; padding: 8px; border: 1px solid #d3aa78; border-radius: 8px; margin-bottom: 10px; font-size: 14px; background: white; font-weight: 500; }
.cash-input-group { display: none; margin-bottom: 10px; }
.cash-input-group input { width: 100%; padding: 8px; border: 1px solid #d3aa78; border-radius: 8px; font-size: 14px; text-align: right; font-weight: 600; }

.cart-buttons { display: flex; gap: 10px; margin-top: 15px; }
.btn-action { flex: 1; padding: 12px; border: none; border-radius: 12px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.3s; text-transform: uppercase; }
.btn-simpan { background: #eadecc; color: #4d2b16; }
.btn-bayar { background: #4d2b16; color: white; }
.btn-simpan:hover { background: #d3aa78; }
.btn-bayar:hover { background: #6e4a2d; }

/* DESIGN DUA KOLOM STRUK (MENGIKUTI ACUAN DESAIN ANDA) */
.print-grid { display: none; grid-template-columns: 1fr 1.1fr; gap: 40px; max-width: 1000px; width: 100%; align-items: start; margin-top: 20px; border-top: 3px solid #3b2314; padding-top: 30px; }
.preview-title { font-size: 24px; font-weight: 700; color: #3b2314; margin-bottom: 20px; text-transform: uppercase; }
.receipt-paper { background-color: #fdf3e7; border-radius: 4px; padding: 25px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); color: #3b2314; font-size: 13px; }
.receipt-header { text-align: center; margin-bottom: 20px; }
.receipt-header img { width: 45px; margin-bottom: 5px; }
.receipt-header h4 { font-size: 20px; font-weight: 700; margin-bottom: 2px; }
.receipt-header p { font-size: 11px; font-style: italic; }
.receipt-metadata { margin-bottom: 15px; line-height: 1.6; }
.receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
.receipt-table th { border-top: 1px dashed #3b2314; border-bottom: 1px dashed #3b2314; padding: 8px 0; font-weight: 600; text-align: left; }
.receipt-table td { padding: 8px 0; }
.receipt-divider { border-top: 1px dashed #3b2314; margin-bottom: 15px; }
.receipt-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
.receipt-row.bold { font-weight: 700; font-size: 15px; margin-top: 5px; margin-bottom: 15px; }
.receipt-footer { text-align: center; margin-top: 20px; font-weight: 600; line-height: 1.5; }

/* RIGHT SIDE: CONTROL PANEL STRUK */
.box-cetak-struk { background-color: #fdf3e7; border-radius: 25px; padding: 35px; box-shadow: 0 2px 10px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 22px; }
.box-cetak-struk h3 { font-size: 26px; color: #3b2314; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
.print-group { display: flex; flex-direction: column; gap: 8px; }
.print-group label { font-size: 18px; font-weight: 600; color: #3b2314; }
.print-group select { width: 100%; height: 48px; border: 2px solid #6e4a2d; border-radius: 12px; padding: 0 15px; background-color: #cdd1d6; color: #3b2314; font-weight: 500; outline: none; font-size: 15px; cursor: pointer; }
.print-group input { width: 100%; height: 48px; border: 2px solid #6e4a2d; border-radius: 12px; padding: 0 15px; background-color: #cdd1d6; color: #3b2314; font-weight: 600; outline: none; font-size: 16px; text-align: center; }
.btn-cetak-action { width: 100%; background-color: #371c0a; color: white; border: none; padding: 15px; border-radius: 12px; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: background-color 0.3s; margin-top: 10px; text-align: center; }
.btn-cetak-action:hover { background-color: #522b11; }

/* RESPONSIVE */
@media(max-width:992px) {
    .pos-layout { flex-direction: column; }
    .right-cart { width: 100%; position: static; }
    .print-grid { grid-template-columns: 1fr; gap: 30px; }
}
</style>

<h1>Keranjang Belanja</h1>

<div class="pos-layout">
    <div class="right-cart">
        <div class="cart-header">Detail Keranjang</div>
        <div class="cart-items-list" id="cartContainer">
            <p style="text-align: center; color: #999; padding: 30px 0; font-size: 14px;">Belum ada item terpilih</p>
        </div>

        <div class="cart-summary">
            <div class="summary-row"><span>Subtotal</span><span id="txtSubtotal">Rp 0</span></div>
            <div class="summary-row" style="align-items: flex-start;">
                <span>Diskon</span>
                <div class="discount-controls">
                    <select id="jenisDiskon" onchange="toggleDiskonInputs(); updateCartUI();">
                        <option value="tidak_ada">Tidak Ada</option>
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                    <div id="diskonInputs" style="display: none; flex-direction: column; gap: 5px;">
                        <div style="display: flex; align-items: center; gap: 5px; justify-content: flex-end;">
                            <span id="labelUnit" style="font-weight: 700; color: #4d2b16; font-size: 13px;">%</span>
                            <input type="number" id="nilaiDiskon" placeholder="Nilai" value="0" min="0" oninput="updateCartUI()">
                        </div>
                        <div id="maxDiskonWrapper" style="display: none; align-items: center; gap: 5px; justify-content: flex-end;">
                            <span style="font-weight: 700; color: #4d2b16; font-size: 13px;">Rp</span>
                            <input type="number" id="maxDiskon" placeholder="Maksimal" value="0" min="0" oninput="updateCartUI()">
                        </div>
                    </div>
                </div>
            </div>
            <div class="summary-row" style="display:none;"><span>Pajak</span><span id="txtPajak">Rp 0</span></div>
            <div class="summary-row total-row"><span>TOTAL</span><span id="txtTotal">Rp 0</span></div>
        </div>

        <div class="payment-section">
            <label for="payMethod">Metode Pembayaran</label>
            <select id="payMethod" class="payment-select" onchange="toggleCashInput()">
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
                <option value="Debit">Debit</option>
            </select>
            
            <div class="cash-input-group" id="cashGroup" style="display: block;">
                <label for="numBayar">Uang Bayar (Rp)</label>
                <input type="number" id="numBayar" value="0" min="0" oninput="hitungKembalian()">
                <div class="summary-row" style="margin-top: 8px;"><span>Kembalian</span><span id="txtKembalian" style="font-weight: 600; color: green;">Rp 0</span></div>
            </div>
        </div>

        <div class="cart-buttons">
            <button class="btn-action btn-simpan" onclick="clearCart()">Clear</button>
            <button class="btn-action btn-bayar" onclick="proceedToCheckout()">Bayar</button>
        </div>
    </div>
</div>

<div class="print-grid" id="printGridWrapper" style="display: none;">
    <div>
        <h2 class="preview-title">Preview Struk</h2>
        
        <div class="receipt-paper">
            <div class="receipt-header">
                <img src="../logo2.png" alt="Logo" onerror="this.style.display='none'">
                <h4>CoffeeShop</h4>
                <p>Brew Your Moments</p>
            </div>
            
            <div class="receipt-metadata">
                <div class="receipt-row"><span>Tanggal</span><span id="tanggalStruk">: -</span></div>
                <div class="receipt-row"><span>No. Transaksi</span><span id="trxStruk">: -</span></div>
                <div class="receipt-row"><span>Kasir</span><span>: <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Lead'); ?></span></div>
            </div>
            
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Produk</th>
                        <th style="width: 20%; text-align: center;">Qty</th>
                        <th style="width: 30%; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody id="detailProduk">
                </tbody>
            </table>
            
            <div class="receipt-divider"></div>
            
            <div class="receipt-row"><span>Subtotal</span><span id="subtotalStruk">Rp 0</span></div>
            <div class="receipt-row"><span>Pajak</span><span id="pajakStruk">Rp 0</span></div>
            <div class="receipt-row"><span>Diskon</span><span id="diskonStruk">Rp 0</span></div>
            
            <div class="receipt-divider"></div>
            
            <div class="receipt-row bold"><span>TOTAL</span><span id="totalStruk">Rp 0</span></div>
            
            <div class="receipt-row"><span>Metode Pembayaran</span><span id="metodeStruk">-</span></div>
            <div class="receipt-row"><span>Dibayar</span><span id="dibayarStruk">Rp 0</span></div>
            <div class="receipt-row"><span>Kembalian</span><span id="kembalianStruk">Rp 0</span></div>
            
            <div class="receipt-footer">
                <p>Terimakasihi</p>
                <p>Selamat Menikmati Kopi Terbaik Kami !</p>
            </div>
        </div>
    </div>

    <div>
        <form action="proses_cetak.php" method="POST" onsubmit="alert('Mengirim dokumen ke mesin printer...');">
            <div class="box-cetak-struk">
                <h3>Cetak Struk</h3>
                
                <div class="print-group">
                    <label>Pilih Printer</label>
                    <select name="printer_name">
                        <option value="">(Nama printer) ▼</option>
                        <option value="thermal_pos_58">Thermal POS-58</option>
                        <option value="epson_tmu220">Epson TM-U220</option>
                    </select>
                </div>

                <div class="print-group">
                    <label>Jumlah Cetak</label>
                    <input type="number" name="jumlah_cetak" value="1" min="1" required>
                </div>

                <button type="submit" class="btn-cetak-action">Cetak</button>
            </div>
        </form>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let subtotalGlobal = 0;
let totalGlobal = 0;

updateCartUI();

function toggleDiskonInputs() {
    const jenis = document.getElementById("jenisDiskon").value;
    const inputs = document.getElementById("diskonInputs");
    const labelUnit = document.getElementById("labelUnit");
    const maxWrapper = document.getElementById("maxDiskonWrapper");

    if (jenis === "tidak_ada") {
        inputs.style.display = "none";
    } else {
        inputs.style.display = "flex";
        labelUnit.textContent = (jenis === "persen") ? "%" : "Rp";
        maxWrapper.style.display = (jenis === "persen") ? "flex" : "none";
    }
}

function calculateDiscount() {
    const jenis = document.getElementById("jenisDiskon").value;
    const nilai = parseFloat(document.getElementById("nilaiDiskon").value) || 0;
    const max = parseFloat(document.getElementById("maxDiskon").value) || 0;
    
    if (jenis === "persen") {
        let disc = subtotalGlobal * (nilai / 100);
        if (max > 0 && disc > max) disc = max;
        return disc;
    } else if (jenis === "nominal") {
        return nilai;
    }
    return 0;
}

function changeQty(id, delta) {
    let idx = cart.findIndex(item => item.id === id);
    if(idx !== -1) {
        cart[idx].qty += delta;
        if(cart[idx].qty <= 0) cart.splice(idx, 1);
    }
    saveCartAndNotify();
}

function saveCartAndNotify() {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartUI();
    if (typeof updateCartBadge === 'function') {
        updateCartBadge(); // Update badge in layout
    }
}

function updateCartUI() {
    const container = document.getElementById("cartContainer");
    if(cart.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #999; padding: 30px 0; font-size: 14px;">Belum ada item terpilih</p>';
        document.getElementById("txtSubtotal").textContent = "Rp 0";
        document.getElementById("txtTotal").textContent = "Rp 0";
        subtotalGlobal = 0; totalGlobal = 0;
        return;
    }

    container.innerHTML = "";
    subtotalGlobal = 0;
    cart.forEach(item => {
        let subItem = item.price * item.qty;
        subtotalGlobal += subItem;
        container.innerHTML += `
            <div class="cart-item">
                <div class="cart-item-info"><h5>${item.nama}</h5><span>Rp ${subItem.toLocaleString('id-ID')}</span></div>
                <div class="cart-qty-control">
                    <button onclick="changeQty('${item.id}', -1)">-</button>
                    <span>${item.qty}</span>
                    <button onclick="changeQty('${item.id}', 1)">+</button>
                </div>
            </div>`;
    });

    let diskonAmount = calculateDiscount();
    totalGlobal = subtotalGlobal - diskonAmount;
    if(totalGlobal < 0) totalGlobal = 0;

    document.getElementById("txtSubtotal").textContent = "Rp " + subtotalGlobal.toLocaleString('id-ID');
    document.getElementById("txtTotal").textContent = "Rp " + totalGlobal.toLocaleString('id-ID');
    
    hitungKembalian();
}

function toggleCashInput() {
    const method = document.getElementById("payMethod").value;
    document.getElementById("cashGroup").style.display = (method === "Tunai") ? "block" : "none";
}

function hitungKembalian() {
    if(document.getElementById("payMethod").value !== "Tunai") return;
    let uangBayar = parseInt(document.getElementById("numBayar").value) || 0;
    let kembalian = uangBayar - totalGlobal;
    document.getElementById("txtKembalian").textContent = "Rp " + (kembalian < 0 ? 0 : kembalian).toLocaleString('id-ID');
}

function clearCart() {
    if(confirm("Apakah Anda yakin ingin menghapus seluruh isi keranjang?")) {
        cart = [];
        localStorage.removeItem("cart");
        localStorage.removeItem("pembayaran");
        
        // Reset Discount
        document.getElementById("jenisDiskon").value = "tidak_ada";
        document.getElementById("nilaiDiskon").value = 0;
        document.getElementById("maxDiskon").value = 0;
        toggleDiskonInputs();
        
        // Reset Payment
        document.getElementById("payMethod").value = "Tunai";
        document.getElementById("numBayar").value = 0;
        toggleCashInput();
        
        updateCartUI();
        if (typeof updateCartBadge === 'function') {
            updateCartBadge();
        }
    }
}

function proceedToCheckout() {
    if(cart.length === 0) return alert("Keranjang kosong!");
    
    let metode = document.getElementById("payMethod").value;
    let uangBayar = parseInt(document.getElementById("numBayar").value) || 0;
    if(metode === "Tunai" && uangBayar < totalGlobal) {
        return alert("Uang bayar kurang!");
    }

    let diskonAmount = calculateDiscount();
    let kembalian = uangBayar - totalGlobal;
    if(kembalian < 0) kembalian = 0;

    let pembayaran = {
        subtotal: subtotalGlobal,
        diskon: diskonAmount,
        pajak: 0,
        total: totalGlobal,
        metode: metode,
        dibayar: metode === "Tunai" ? uangBayar : totalGlobal,
        kembalian: metode === "Tunai" ? kembalian : 0
    };
    localStorage.setItem("pembayaran", JSON.stringify(pembayaran));
    window.location.href = 'simpan_transaksi.php';
}
</script>
<?php render_layout_end(); ?>