<?php
include 'layout.php';
render_layout_start("Pilih Produk - CoffeeShop");
?>

<style>
    .search { max-width:500px; position:relative; margin-bottom:25px; }
    .search input { width:100%; height:48px; border:2px solid #6e4a2d; border-radius:12px; padding-left:20px; padding-right:50px; outline: none; }
    .search i { position:absolute; right:18px; top:14px; color:#6e4a2d; font-size: 18px; cursor: pointer; }

    .category { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:25px; }
    .category button { border:none; padding:10px 25px; border-radius:20px; background:#d3aa78; cursor:pointer; transition:0.3s; font-weight: 500; color: #2f180a; }
    .category button:hover { background:#a67c52; color:white; }
    .category .active { background:#4d2b16; color:white; }

    .products { display:grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap:25px; }
    .card { background:#d3aa78; padding:15px; border-radius:20px; position:relative; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.05); color: #2f180a; }
    .card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.12); background: #e1bc8a; }
    .card img { width:100%; height:150px; object-fit:cover; background:white; border-radius:12px; }
    .card h4 { margin-top:12px; font-size: 16px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .card p { font-size:14px; font-weight: 700; margin-top: 5px; }
    .plus { position:absolute; right:12px; bottom:12px; background:#3b2314; width:38px; height:38px; border-radius:50%; display:flex; justify-content:center; align-items:center; color:white; cursor:pointer; font-weight: bold; transition: 0.2s; }
    .plus:hover { background: #d3aa78; color: #3b2314; border: 2px solid #3b2314; }
</style>

<h1>Pilih Produk</h1>

<div class="search">
  <input type="text" id="searchInput" placeholder="Cari nama menu coffee atau snack...">
  <i class="fa-solid fa-magnifying-glass" onclick="searchProduk()"></i>
</div>

<div class="category">
    <button class="active" onclick="filterProduk('all', this)">Semua</button>
    <button onclick="filterProduk('coffee', this)">Coffee</button>
    <button onclick="filterProduk('noncoffee', this)">Non Coffee</button>
    <button onclick="filterProduk('tea', this)">Tea</button>
    <button onclick="filterProduk('snack', this)">Snack</button>
</div>

<div class="products">
    <?php 
    $query = mysqli_query($koneksi, "SELECT * FROM produk");
    if ($query):
        while($row = mysqli_fetch_assoc($query)): 
            $kategori_clean = strtolower(str_replace(' ', '', $row['kategori'] ?? 'coffee'));
            $harga_jual = $row['harga_jual'] ?? ($row['harga_beli'] * 1.3);
            $nama_barang = $row['nama_barang'] ?? 'Produk';
            $gambar = !empty($row['foto']) ? "../foto/" . $row['foto'] : "../foto/americano.jpg";
    ?> 
        <div class="card" data-id="<?php echo $row['id_produk']; ?>" data-category="<?php echo $kategori_clean; ?>" data-name="<?php echo htmlspecialchars($nama_barang); ?>" data-price="<?php echo $harga_jual; ?>">
            <img src="<?php echo $gambar; ?>" onerror="this.src='../foto/americano.jpg'">
            <h4><?php echo htmlspecialchars($nama_barang); ?></h4>
            <p>Rp <?php echo number_format($harga_jual, 0, ',', '.'); ?></p>
            <div class="plus" onclick="addToCartDirect('<?php echo htmlspecialchars($nama_barang); ?>', <?php echo $harga_jual; ?>, event)">+</div>
        </div>
    <?php 
        endwhile; 
    endif; 
    ?>
</div>

<script>
// Fungsi Pencarian
function searchProduk() {
    const input = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll(".card").forEach(item => {
        const nama = item.dataset.name.toLowerCase();
        item.style.display = nama.includes(input) ? "block" : "none";
    });
}
document.getElementById("searchInput").addEventListener("keyup", searchProduk);

// Fungsi Filter Kategori
function filterProduk(kategori, btn){
    document.querySelectorAll('.category button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.card').forEach(item => {
        item.style.display = (kategori === 'all' || item.dataset.category.includes(kategori)) ? 'block' : 'none';
    });
}

let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Fungsi Tambah ke Keranjang
function addToCartDirect(name, price, event) {
    const card = event.target.closest(".card");
    if (!card) return;
    const id = card.dataset.id;
    let existing = cart.find(item => item.id === id);
    if(existing) existing.qty++;
    else cart.push({ id: id, nama: name, price: price, qty: 1 });
    localStorage.setItem("cart", JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') updateCartBadge();
    alert(name + " berhasil ditambahkan!");
}
</script>

<?php render_layout_end(); ?>
