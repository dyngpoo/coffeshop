<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once 'layout.php';

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data dari tabel produk untuk kasir
$produk_tersedia = false;
if (isset($koneksi)) {
    $produk_query = mysqli_query($koneksi, "SELECT * FROM produk");
    if ($produk_query && mysqli_num_rows($produk_query) > 0) {
        $produk_tersedia = true;
    }
}

render_layout_start("POS / Kasir - CoffeeShop");
?>

<style>
/* LAYOUT 2 KOLOM (PRODUK & KERANJANG) */
.pos-layout { display: flex; gap: 25px; margin-bottom: 30px; align-items: flex-start; flex-wrap: wrap; } /* Allow wrapping for responsiveness */
.left-products { flex: 1.6; min-width: 0; }
.right-cart { width: 380px; background: #fffcf7; border: 2px solid #d3aa78; border-radius: 20px; padding: 25px; flex-shrink: 0; position: sticky; top: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

/* SEARCH & CATEGORY */
.search{ max-width:100%; position:relative; margin-bottom:20px; }
.search input{ width:100%; height:45px; border:2px solid #6e4a2d; border-radius:25px; padding-left:20px; padding-right:50px; font-size: 14px; }
.search i{ position:absolute; right:20px; top:13px; color:#6e4a2d; cursor:pointer; font-size: 18px; }

.category { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:25px; }
.category button { border:none; padding:10px 20px; border-radius:20px; background:#d3aa78; cursor:pointer; transition:0.3s; color: #2f180a; font-weight: 500; font-size: 14px; }
.category button:hover { background:#a67c52; color:white; }
.category .active { background:#4d2b16; color:white; }

/* PRODUCTS GRID */
.products{ display:grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap:20px; }
.card{ background:#d3aa78; padding:15px; border-radius:20px; position:relative; color: #2f180a; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
.card img{ width:100%; height:120px; object-fit:contain; background:white; border-radius:15px; }
.card h4{ margin-top:10px; font-size:15px; font-weight:600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.card p{ font-size:14px; font-weight:bold; margin-top:3px; }
.plus{ position:absolute; right:15px; bottom:15px; background:#3b2314; width:32px; height:32px; border-radius:50%; display:flex; justify-content:center; align-items:center; color:white; cursor:pointer; font-weight:bold; transition: 0.2s; }
.plus:hover { background: #d3aa78; color: #3b2314; border: 2px solid #3b2314; }

/* PANEL KERANJANG */
.cart-header { font-size: 18px; font-weight: 700; color: #4d2b16; border-bottom: 2px dashed #d3aa78; padding-bottom: 10px; margin-bottom: 15px; text-transform: uppercase; }
.cart-items-list { max-height: 200px; overflow-y: auto; margin-bottom: 15px; padding-right: 5px; }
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
</style>
            <h1>KASIR / POINT OF SALE</h1>

            <div class="pos-layout">
                <div class="left-products" style="flex: 1;"> <!-- Make products take full width -->
                    <div class="search"><input type="text" id="searchInput" placeholder="Cari Produk..."><i class="fa-solid fa-magnifying-glass" onclick="searchProduk()"></i></div>
                    <div class="category">
                        <button class="active" onclick="filterProduk('all', this)">Semua</button>
                        <button onclick="filterProduk('coffee', this)">Coffee</button>
                        <button onclick="filterProduk('noncoffee', this)">Non Coffee</button>
                        <button onclick="filterProduk('tea', this)">Tea</button>
                        <button onclick="filterProduk('snack', this)">Snack</button>
                    </div>

                    <div class="products">
                        <?php if ($produk_tersedia): while($row = mysqli_fetch_assoc($produk_query)): 
                                $kategori_clean = strtolower(str_replace(' ', '', $row['kategori'] ?? 'coffee'));
                                $harga_jual = $row['harga_jual'] ?? ($row['harga_beli'] * 1.3);
                                $nama_barang = $row['nama_barang'] ?? 'Produk';
                                $gambar = !empty($row['foto']) ? "../foto/" . $row['foto'] : "../foto/americano.jpg";
                        ?> 
                            <div class="card" data-id="<?php echo $row['id_produk']; ?>" data-category="<?php echo $kategori_clean; ?>" data-name="<?php echo htmlspecialchars($nama_barang); ?>" data-price="<?php echo $harga_jual; ?>">
                                <img src="<?php echo $gambar; ?>" onerror="this.src='../foto/americano.jpg'"><h4><?php echo htmlspecialchars($nama_barang); ?></h4><p>Rp <?php echo number_format($harga_jual, 0, ',', '.'); ?></p>
                                <div class="plus" onclick="addToCartDirect('<?php echo htmlspecialchars($nama_barang); ?>', <?php echo $harga_jual; ?>, event)">+</div>
                            </div>
                        <?php endwhile; else: ?>
                            <div class="card" data-category="coffee" data-name="Latte" data-price="22000"><img src="../foto/americano.jpg"><h4>Latte</h4><p>Rp22.000</p><div class="plus" onclick="addToCartDirect('Latte', 22000)">+</div></div>
                            <div class="card" data-category="coffee" data-name="Americano" data-price="25000"><img src="../foto/americano.jpg"><h4>Americano</h4><p>Rp25.000</p><div class="plus" onclick="addToCartDirect('Americano', 25000)">+</div></div>
                            <div class="card" data-category="noncoffee" data-name="Choco Cream" data-price="28000"><img src="../foto/chococream.jpg"><h4>Choco Cream</h4><p>Rp28.000</p><div class="plus" onclick="addToCartDirect('Choco Cream', 28000)">+</div></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- The right-cart section is moved to lead/keranjang.php -->
            </div>

            <!-- The print-grid section is moved to lead/keranjang.php or cetak_struk.php -->
<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

function toggleMenu(){ document.getElementById("sidebar").classList.toggle("show"); } // Menggunakan const untuk variabel yang tidak berubah

function searchProduk() {
    const input = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll(".card").forEach(item => {
        item.style.display = item.dataset.name.toLowerCase().includes(input) ? "block" : "none";
    });
}
document.getElementById("searchInput").addEventListener("keyup", searchProduk);

function filterProduk(kategori, btn){
    document.querySelectorAll('.category button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.card').forEach(item => {
        item.style.display = (kategori === 'all' || item.dataset.category.includes(kategori)) ? 'block' : 'none';
    });
}

function addToCartDirect(name, price) {
    const target = (arguments[2] && arguments[2].target) ? arguments[2].target : event.target;
    const card = target.closest(".card"); 
    if (!card) return; // Pastikan card ditemukan
    const id = card.dataset.id; // Mengambil id_produk
    let existing = cart.find(item => item.id === id); // Mencari berdasarkan id
    if(existing) existing.qty++; else cart.push({ id: id, nama: name, price: price, qty: 1 }); // Menyimpan id_produk
    saveCartAndNotify(name); // Save cart and trigger badge update
}

function changeQty(id, delta) {
    let idx = cart.findIndex(item => item.id === id);
    if(idx !== -1) {
        cart[idx].qty += delta;
        if(cart[idx].qty <= 0) cart.splice(idx, 1);
    }
    saveCartAndNotify();
}

function saveCartAndNotify(productName = null) {
    localStorage.setItem("cart", JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') {
        updateCartBadge(); // Update badge in layout
    }
    if (productName) alert(productName + " berhasil ditambahkan ke keranjang!");
}
</script>

<?php render_layout_end(); ?>