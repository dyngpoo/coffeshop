<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$path_koneksi = __DIR__ . '/../koneksi.php'; 
require_once $path_koneksi; 

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$user_query = mysqli_query($koneksi, "SELECT nama_lengkap, role FROM users WHERE id_user = '$id_user'");
$user_data = mysqli_fetch_assoc($user_query);
$nama_user = $user_data['nama_lengkap'] ?? 'Barista';
$role_user = $user_data['role'] ?? 'Kasir';

$current_page = basename($_SERVER['PHP_SELF']);

function render_layout_start($title) {
    global $current_page, $nama_user, $role_user;
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?></title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
        <style>
            * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
            body { background:#f5f5f5; color: #3b2314; }
            .container { display:flex; min-height:100vh; }
            .sidebar { width:260px; background: linear-gradient(rgba(55,28,10,.88), rgba(55,28,10,.88)), url('../assets/coofe.png') center/cover; color:white; padding:20px; transition: .4s; position: fixed; top: 0; height: 100vh; overflow-y: auto; }
            
            /* Custom Scrollbar for Sidebar */
            .sidebar::-webkit-scrollbar { width: 5px; }
            .sidebar::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); }
            .sidebar::-webkit-scrollbar-thumb { background: #d3aa78; border-radius: 10px; }
            .sidebar::-webkit-scrollbar-thumb:hover { background: #a67c52; }

            .logo { text-align:center; margin-bottom:30px; }
            .logo img { width:70px; }
            .logo h3 { font-size:20px; margin-top:5px; letter-spacing: 1px; font-weight: 700; }
            .logo p { font-size:12px; opacity: 0.8; }
            .menu a { display:block; padding:12px 15px; color:#fff; text-decoration:none; border-radius:10px; margin-bottom:8px; transition:.3s; font-size: 14px; }
            .menu a:hover, .menu .active { background:#d3aa78; color:#2f180a; font-weight: 600; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
            .menu i { width:25px; }
            .menu-section { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 15px 0 5px 12px; color: #d3aa78; }
            .content { flex:1; background:#f9f9f9; display: flex; flex-direction: column; margin-left: 260px; min-height: 100vh; transition: .4s; }
            .topbar { display:flex; justify-content:space-between; align-items:center; padding:20px 30px; border-bottom:2px solid #c99862; }
            .topbar h2 { font-size:18px; color:#3b2314; }
            .date { background:#d3aa78; padding:10px 20px; border-radius:30px; font-size:14px; color: #2f180a; }
            .main { padding:30px; flex: 1; }
            .main h1 { font-size:28px; color:#3b2314; margin-bottom:20px; text-transform: uppercase; }
            .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; transition: 0.3s; text-decoration: none; display: inline-block; text-align: center; }
            .btn-primary { background: #4d2b16; color: white; }
            .btn-primary:hover { background: #6e4a2d; }
            .btn-secondary { background: #ccc; color: #333; }
            .btn-secondary:hover { background: #bbb; }
            .form-group { margin-bottom: 15px; }
            .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
            .form-control { width: 100%; padding: 10px; border: 1px solid #6e4a2d; border-radius: 8px; font-size: 14px; }
            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            table th, table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
            table th { background-color: #d3aa78; color: #2f180a; }
            @media(max-width:768px){
                .sidebar { position:fixed; left:-260px; top:0; height:100%; z-index:1000; }
                .sidebar.show { left:0; }
                .content { margin-left: 0; }
            }
        </style>
    </head>
    <body>
    <div class="container">
        <div class="sidebar" id="sidebar">
            <div class="logo">
                <img src="../logo2.png" alt="Logo">
                <h3>CoffeeShop</h3>
                <p>Barista Edition</p>
            </div>
            <div class="menu">
                <a class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fa-solid fa-mug-hot"></i> Pilih Produk
                </a>
                <a class="<?php echo ($current_page == 'tambah_keranjang.php') ? 'active' : ''; ?>" href="tambah_keranjang.php" id="cartMenuItem">
                    <i class="fa-solid fa-cart-shopping"></i> Keranjang <span id="cartBadge" style="background: red; color: white; border-radius: 50%; padding: 2px 7px; font-size: 10px; margin-left: 5px; display: none;">0</span>
                </a>
                <a class="<?php echo ($current_page == 'simpan_transaksi.php') ? 'active' : ''; ?>" href="simpan_transaksi.php">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi
                </a>
                <a class="<?php echo ($current_page == 'cetak_struk.php') ? 'active' : ''; ?>" href="cetak_struk.php">
                    <i class="fa-solid fa-print"></i> Cetak Struk
                </a>
                <div class="menu-section">Operasional</div>
                <a class="<?php echo ($current_page == 'input_quality.php') ? 'active' : ''; ?>" href="input_quality.php">
                    <i class="fa-solid fa-check"></i> Quality Control
                </a>
                <a class="<?php echo ($current_page == 'lihat_stokbarang.php') ? 'active' : ''; ?>" href="lihat_stokbarang.php">
                    <i class="fa-solid fa-box"></i> Cek Stok
                </a>
                <a href="../logout.php" style="margin-top: 20px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
        <div class="content">
            <div class="topbar">
                <h2>Halo, <b><?php echo $nama_user; ?></b></h2>
                <div class="date" id="realtime"></div>
            </div>
            <div class="main">
    <?php
}

function render_layout_end() {
    ?>
            </div>
        </div>
    </div>
    <script>
        function updateTime() {
            const now = new Date();
            const tanggal = now.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
            const jam = now.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit", hour12: false });
            document.getElementById("realtime").textContent = `${tanggal} | ${jam}`;
        }
        setInterval(updateTime, 1000); updateTime();
        function updateCartBadge() {
            const cart = JSON.parse(localStorage.getItem("cart")) || [];
            const cartBadge = document.getElementById("cartBadge");
            if (cartBadge) {
                const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
                cartBadge.textContent = totalItems;
                cartBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
            }
        }
        updateCartBadge();
        window.addEventListener('storage', updateCartBadge);
    </script>
    </body>
    </html>
    <?php
}
?>