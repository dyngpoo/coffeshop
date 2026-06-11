<?php
include 'layout.php';
render_layout_start("Dashboard Kasir - Lihat Stok Barang");
?>

<style>
/* SEARCH BAR STYLING */
.search-container {
position: relative;
max-width: 650px;
width: 100%;
margin-bottom: 30px;
}

.search-input {
width: 100%;
height: 45px;
padding: 10px 45px 10px 20px;
border: 2px solid #3b2314;
border-radius: 25px;
font-size: 16px;
outline: none;
background-color: #fff;
color: #3b2314;
}

.search-container i {
position: absolute;
right: 20px;
top: 50%;
transform: translateY(-50%);
color: #3b2314;
font-size: 18px;
pointer-events: none;
}

/* STOCK TABLE STYLING */
.table-responsive {
overflow-x: auto;
margin-bottom: 15px;
}

.stock-table {
width: 100%;
border-collapse: collapse;
background-color: #fff;
}

.stock-table th, .stock-table td {
border: 2px solid #000000;
padding: 12px 15px;
text-align: center;
font-size: 15px;
color: #3b2314;
vertical-align: middle;
}

.stock-table th {
background-color: #d3aa78;
font-weight: 700;
text-transform: uppercase;
font-size: 14px;
}

.stock-table tbody tr td:nth-child(2) {
text-align: center; /* Sesuai gambar, nama barang rata tengah */
font-weight: 500;
}

/* FOOTER TEXT ABOVE TABLE */
.table-info-text {
font-size: 15px;
color: #7c7c7c;
margin-top: 15px;
font-weight: 500;
}

/* RESPONSIVE */
.mobile-btn{
display:none;
font-size:25px;
cursor:pointer;
}

@media(max-width:768px){
.sidebar{
position:fixed;
left:-260px;
top:0;
height:100%;
z-index:1000;
transition:.4s;
}

.sidebar.show{
left:0;
}

.mobile-btn{
display:block;
}

.topbar{
padding:15px;
}

.main{
padding:15px;
}

.main h1{
font-size:24px;
}

.date{
display:none;
}
}
</style>
            <h1>Stok Barang</h1>
            
            <div class="search-container">
                <input type="text" class="search-input" id="searchBar" onkeyup="cariBarang()" placeholder="Cari nama barang...">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <div class="table-responsive">
                <table class="stock-table" id="tabelStok">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No</th>
                            <th style="width: 25%;">Nama Barang</th>
                            <th style="width: 22%;">Kategori</th>
                            <th style="width: 15%;">Satuan</th>
                            <th style="width: 15%;">Stok</th>
                            <th style="width: 15%;">Minimum Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM produk");
                        while($row = mysqli_fetch_assoc($query)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                            <td><?= htmlspecialchars($row['satuan']); ?></td>
                            <td><?= $row['stok']; ?></td>
                            <td>10</td> <!-- Ambang batas minimal stok -->
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php
            $total_data = mysqli_num_rows($query);
            ?>
            <div class="table-info-text">
                Menampilkan <?= $total_data; ?> Produk Tersedia
            </div>

<script>
// Fungsi tambahan untuk pencarian barang secara realtime di tabel
function cariBarang() {
    const input = document.getElementById("searchBar").value.toLowerCase();
    const table = document.getElementById("tabelStok");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        const tdNama = tr[i].getElementsByTagName("td")[1];
        if (tdNama) {
            const textValue = tdNama.textContent || tdNama.innerText;
            tr[i].style.display = textValue.toLowerCase().includes(input) ? "" : "none";
        }
    }
}
</script>

<?php render_layout_end(); ?>