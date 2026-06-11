<?php
include 'layout.php';
render_layout_start("Keranjang Belanja - CoffeeShop");
?>

<style>
    .pos-layout { display: flex; gap: 25px; margin-bottom: 30px; align-items: flex-start; flex-wrap: wrap; }
    .right-cart { width: 100%; background: #fffcf7; border: 2px solid #d3aa78; border-radius: 20px; padding: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .cart-header { font-size: 18px; font-weight: 700; color: #4d2b16; border-bottom: 2px dashed #d3aa78; padding-bottom: 10px; margin-bottom: 15px; text-transform: uppercase; }
    .cart-items-list { max-height: 300px; overflow-y: auto; margin-bottom: 15px; }
    .cart-item { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 10px 12px; border-radius: 12px; border: 1px solid #eadecc; margin-bottom: 8px; }
    .cart-qty-control { display: flex; align-items: center; gap: 8px; }
    .cart-qty-control button { background: #4d2b16; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; }
    .cart-summary { border-top: 2px dashed #d3aa78; padding-top: 12px; margin-top: 10px; }
    .summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 14px; }
    .summary-row.total-row { font-size: 20px; font-weight: 700; color: #4d2b16; }
    .discount-controls select, .discount-controls input { width: 130px; padding: 4px 8px; border: 1px solid #d3aa78; border-radius: 6px; text-align: right; }
    .payment-section { margin-top: 15px; border-top: 1px solid #eadecc; padding-top: 12px; }
    .payment-select { width: 100%; padding: 8px; border: 1px solid #d3aa78; border-radius: 8px; margin-bottom: 10px; }
    .cart-buttons { display: flex; gap: 10px; margin-top: 15px; }
    .btn-action { flex: 1; padding: 12px; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; text-transform: uppercase; }
    .btn-clear { background: #eadecc; color: #4d2b16; }
    .btn-bayar { background: #4d2b16; color: white; }
</style>

<div class="pos-layout">
    <div class="right-cart">
        <div class="cart-header">Detail Keranjang</div>
        <div id="cartContainer" class="cart-items-list"></div>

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
                    <div id="diskonInputs" style="display: none; flex-direction: column; gap: 5px; margin-top:5px;">
                        <div style="display: flex; align-items: center; gap: 5px; justify-content: flex-end;">
                            <span id="labelUnit" style="font-weight: 700;">%</span>
                            <input type="number" id="nilaiDiskon" value="0" min="0" oninput="updateCartUI()">
                        </div>
                        <div id="maxDiskonWrapper" style="display: none; align-items: center; gap: 5px; justify-content: flex-end;">
                            <span style="font-weight: 700;">Rp</span>
                            <input type="number" id="maxDiskon" placeholder="Maksimal" value="0" min="0" oninput="updateCartUI()">
                        </div>
                    </div>
                </div>
            </div>
            <div class="summary-row total-row"><span>TOTAL</span><span id="txtTotal">Rp 0</span></div>
        </div>

        <div class="payment-section">
            <label>Metode Pembayaran</label>
            <select id="payMethod" class="payment-select" onchange="toggleCashInput()">
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
            </select>
            <div id="cashGroup">
                <label>Uang Bayar (Rp)</label>
                <input type="number" id="numBayar" class="form-control" value="0" oninput="hitungKembalian()">
                <div class="summary-row" style="margin-top: 10px;"><span>Kembalian</span><span id="txtKembalian" style="font-weight: 700; color: green;">Rp 0</span></div>
            </div>
        </div>

        <div class="cart-buttons">
            <button class="btn-action btn-clear" onclick="clearCart()">Clear</button>
            <button class="btn-action btn-bayar" onclick="proceedToCheckout()">Bayar</button>
        </div>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let subtotalGlobal = 0, totalGlobal = 0;

function toggleDiskonInputs() {
    const jenis = document.getElementById("jenisDiskon").value;
    document.getElementById("diskonInputs").style.display = (jenis === "tidak_ada") ? "none" : "flex";
    document.getElementById("labelUnit").textContent = (jenis === "persen") ? "%" : "Rp";
    document.getElementById("maxDiskonWrapper").style.display = (jenis === "persen") ? "flex" : "none";
}

function calculateDiscount() {
    const jenis = document.getElementById("jenisDiskon").value;
    const nilai = parseFloat(document.getElementById("nilaiDiskon").value) || 0;
    const max = parseFloat(document.getElementById("maxDiskon").value) || 0;
    if (jenis === "persen") {
        let disc = subtotalGlobal * (nilai / 100);
        return (max > 0 && disc > max) ? max : disc;
    }
    return (jenis === "nominal") ? nilai : 0;
}

function updateCartUI() {
    const container = document.getElementById("cartContainer");
    if(cart.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #999; padding: 20px 0;">Keranjang kosong</p>';
        document.getElementById("txtSubtotal").textContent = "Rp 0";
        document.getElementById("txtTotal").textContent = "Rp 0";
        return;
    }
    container.innerHTML = ""; subtotalGlobal = 0;
    cart.forEach(item => {
        let subItem = item.price * item.qty; subtotalGlobal += subItem;
        container.innerHTML += `
            <div class="cart-item">
                <div><h5>${item.nama}</h5><span>Rp ${subItem.toLocaleString('id-ID')}</span></div>
                <div class="cart-qty-control">
                    <button onclick="changeQty('${item.id}', -1)">-</button>
                    <span>${item.qty}</span>
                    <button onclick="changeQty('${item.id}', 1)">+</button>
                </div>
            </div>`;
    });
    let disc = calculateDiscount(); totalGlobal = Math.max(0, subtotalGlobal - disc);
    document.getElementById("txtSubtotal").textContent = "Rp " + subtotalGlobal.toLocaleString('id-ID');
    document.getElementById("txtTotal").textContent = "Rp " + totalGlobal.toLocaleString('id-ID');
    hitungKembalian();
}

function changeQty(id, delta) {
    let idx = cart.findIndex(i => i.id === id);
    if(idx !== -1) { cart[idx].qty += delta; if(cart[idx].qty <= 0) cart.splice(idx, 1); }
    localStorage.setItem("cart", JSON.stringify(cart)); updateCartUI(); if(typeof updateCartBadge === 'function') updateCartBadge();
}

function clearCart() {
    if(!confirm("Hapus keranjang?")) return;
    cart = []; localStorage.removeItem("cart"); localStorage.removeItem("pembayaran");
    document.getElementById("jenisDiskon").value = "tidak_ada"; toggleDiskonInputs();
    updateCartUI(); if(typeof updateCartBadge === 'function') updateCartBadge();
}

function proceedToCheckout() {
    if(cart.length === 0) return alert("Keranjang kosong!");
    let met = document.getElementById("payMethod").value;
    let bay = parseInt(document.getElementById("numBayar").value) || 0;
    if(met === "Tunai" && bay < totalGlobal) return alert("Uang kurang!");

    localStorage.setItem("pembayaran", JSON.stringify({
        subtotal: subtotalGlobal, diskon: calculateDiscount(), pajak: 0, total: totalGlobal,
        metode: met, dibayar: met === "Tunai" ? bay : totalGlobal, kembalian: met === "Tunai" ? (bay - totalGlobal) : 0
    }));
    window.location.href = 'simpan_transaksi.php';
}

function toggleCashInput() { document.getElementById("cashGroup").style.display = (document.getElementById("payMethod").value === "Tunai") ? "block" : "none"; }
function hitungKembalian() {
    let bay = parseInt(document.getElementById("numBayar").value) || 0;
    document.getElementById("txtKembalian").textContent = "Rp " + Math.max(0, bay - totalGlobal).toLocaleString('id-ID');
}
updateCartUI();
</script>

<?php render_layout_end(); ?>