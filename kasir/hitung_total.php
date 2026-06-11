<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['id_user'])){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Kasir - Hitung Total</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f5f5f5;
}

.container{
display:flex;
min-height:100vh;
}

/* SIDEBAR */
.sidebar{
width:260px;
background:
linear-gradient(rgba(55,28,10,.88),
rgba(55,28,10,.88)),
url('../assets/coofe.png');

background-size:cover;
background-position:center;

color:white;
padding:20px;
position: fixed;
top: 0;
height: 100vh;
}

.logo{
text-align:center;
margin-bottom:30px;
}

.logo img{
width:70px;
}

.logo h3{
font-size:22px;
}

.logo p{
font-size:12px;
}

.menu a{
display:block;
padding:12px;
color:#fff;
text-decoration:none;
border-radius:10px;
margin-bottom:8px;
transition:.3s;
}

.menu a:hover,
.menu .active{
background:#d3aa78;
color:#2f180a;
}

.menu i{
width:25px;
}

/* CONTENT */
.content{
flex:1;
background:#f9f9f9;
display: flex;
flex-direction: column;
margin-left: 260px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 30px;
border-bottom:2px solid #c99862;
}

.topbar h2{
font-size:24px;
color:#3b2314;
}

.date{
background:#d3aa78;
padding:10px 20px;
border-radius:30px;
font-size:14px;
}

.main{
padding:30px;
flex: 1;
}

.main h1{
font-size:32px;
color:#3b2314;
margin-bottom:25px;
text-transform: uppercase;
font-weight: 700;
letter-spacing: 1px;
}

/* CALCULATION CONTAINER (RINGKASAN BOX) */
.ringkasan-box {
background-color: #fdf3e7;
border-radius: 25px;
padding: 35px;
max-width: 800px;
width: 100%;
margin-bottom: 30px;
box-shadow: 0 2px 10px rgba(0,0,0,0.02);
}

.ringkasan-box h3 {
font-size: 24px;
color: #3b2314;
text-transform: uppercase;
font-weight: 700;
margin-bottom: 25px;
letter-spacing: 0.5px;
}

/* Row Style Inside Summary Box */
.summary-row {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 20px;
font-size: 20px;
color: #3b2314;
}

.summary-row .label-text {
font-weight: 500;
}

.summary-row .value-text {
font-weight: 600;
text-align: right;
}

/* Discount Filter Elements */
.discount-controls {
display: flex;
align-items: center;
gap: 15px;
}

.select-discount {
height: 40px;
padding: 0 15px;
border: 2px solid #6e4a2d;
border-radius: 12px;
background-color: #fff;
color: #3b2314;
font-weight: 600;
outline: none;
cursor: pointer;
font-size: 14px;
min-width: 130px;
}

.input-discount {
height: 40px;
padding: 0 15px;
border: 2px solid #6e4a2d;
border-radius: 12px;
background-color: #fff;
color: #3b2314;
outline: none;
font-size: 14px;
width: 220px;
text-align: center;
}

/* FINAL TOTAL BAR */
.total-bar {
background-color: #371c0a;
color: white;
border-radius: 15px;
padding: 15px 25px;
display: flex;
justify-content: space-between;
align-items: center;
margin-top: 30px;
font-size: 24px;
font-weight: 700;
text-transform: uppercase;
letter-spacing: 1px;
}

/* NAV BUTTONS AREA */
.navigation-buttons {
display: flex;
gap: 20px;
max-width: 800px;
width: 100%;
}

.btn-nav {
flex: 1;
padding: 15px;
border-radius: 15px;
font-size: 16px;
font-weight: 700;
text-transform: uppercase;
cursor: pointer;
border: none;
transition: .3s;
text-align: center;
text-decoration: none;
}

.btn-kembali {
background-color: #fdf3e7;
color: #371c0a;
border: 2px solid #6e4a2d;
}

.btn-kembali:hover {
background-color: #ebdcd0;
}

.btn-lanjut {
background-color: #371c0a;
color: white;
}

.btn-lanjut:hover {
background-color: #522b11;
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

.ringkasan-box {
padding: 20px;
}

.summary-row {
font-size: 16px;
flex-direction: column;
align-items: flex-start;
gap: 10px;
}

.summary-row .value-text {
width: 100%;
text-align: left;
}

.discount-controls {
flex-direction: column;
width: 100%;
align-items: flex-start;
}

.select-discount, .input-discount {
width: 100%;
}

.total-bar {
font-size: 18px;
padding: 12px 15px;
}

.navigation-buttons {
flex-direction: column;
gap: 10px;
}
}
</style>
</head>

<body>

<div class="container">
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="../logo2.png" alt="Logo">
            <h3>CoffeeShop</h3>
            <p>Brew Your Moments</p>
        </div>

        <div class="menu">
            <a href="dashboard.php">
                <i class="fa-solid fa-mug-hot"></i> Pilih Produk
            </a>
            <a href="input_quality.php">
                <i class="fa-solid fa-check"></i> Input Quality
            </a>
            <a href="tambah_keranjang.php">
                <i class="fa-solid fa-cart-shopping"></i> Tambah Keranjang
            </a>
            <a class="active" href="#">
                <i class="fa-solid fa-calculator"></i> Hitung Total
            </a>
            <a href="bayar.php">
                <i class="fa-solid fa-money-bill"></i> Bayar
            </a>
            <a href="simpan_transaksi.php">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi
            </a>
            <a href="cetak_struk.php">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </a>
            <a href="lihat_stokbarang.php">
                <i class="fa-solid fa-box"></i> Lihat Stok Barang
            </a>
            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>

    <div class="content">
        <div class="topbar">
            <div>
                <span class="mobile-btn" onclick="toggleMenu()">☰</span>
                <h2>Selamat Datang, <b>Barista</b></h2>
            </div>
            <div class="date" id="realtime"></div>
        </div>

        <div class="main">
            <h1>Hitung Total</h1>
            
            <form action="bayar.php" method="POST">
                
                <div class="ringkasan-box">
                    <h3>Ringkasan</h3>
                    
                    <div class="summary-row">
                        <span class="label-text">Subtotal</span>
                       <span class="value-text" id="subtotal">Rp 0</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label-text">Diskon</span>
                        <div class="value-text discount-controls">
                           <select id="jenisDiskon"
        class="select-discount"
        name="jenis_diskon">

    <option value="tidak_ada">Tidak Ada</option>
    <option value="persen">Persen (%)</option>
    <option value="nominal">Nominal (Rp)</option>

</select>
                         <input type="number"
       id="nilaiDiskon"
       class="input-discount"
       name="nilai_diskon"
       placeholder="Isi diskon">   
                        </div>
                    </div>
                    
                    <div class="summary-row">
    <span class="label-text">Pajak</span>
    <span class="value-text" id="pajak">Rp 0</span>
</div>
                    
                    <div class="total-bar">
                        <span>Total</span>
                        <span id="totalBayar">
Rp 0
</span>
                    </div>
                </div>

                <div class="navigation-buttons">
                    <a href="tambah_keranjang.php" class="btn-nav btn-kembali">Kembali</a>
                    <button type="submit"
        class="btn-nav btn-lanjut"
        onclick="simpanPembayaran()">
    Lanjut Ke Pembayaran
</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("show");
}

function updateTime() {
    const now = new Date();
    const tanggal = now.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
    });
    const jam = now.toLocaleTimeString("id-ID", {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
    });
    document.getElementById("realtime").textContent = `${tanggal} | ${jam}`;
}

setInterval(updateTime, 1000);
updateTime();
</script>
<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];

let subtotal = 0;
let totalQty = 0;

cart.forEach(item => {

    if(!item.price || !item.qty){
        return;
    }

    subtotal += item.price * item.qty;
    totalQty += item.qty;
});

let pajak = totalQty * 1000;

// tampil subtotal & pajak awal
document.getElementById("subtotal").innerHTML =
    "Rp " + subtotal.toLocaleString("id-ID");

document.getElementById("pajak").innerHTML =
    "Rp " + pajak.toLocaleString("id-ID");

// fungsi hitung total
function hitungTotal(){

    let jenisDiskon =
        document.getElementById("jenisDiskon").value;

    let nilaiDiskon =
        parseFloat(document.getElementById("nilaiDiskon").value) || 0;

    let diskon = 0;

    if(jenisDiskon === "persen"){

        diskon = subtotal * nilaiDiskon / 100;

    }else if(jenisDiskon === "nominal"){

        diskon = nilaiDiskon;
    }

    let total = subtotal + pajak - diskon;

    if(total < 0){
        total = 0;
    }

    document.getElementById("totalBayar").innerHTML =
        "Rp " + total.toLocaleString("id-ID");
}

// jalankan pertama kali
hitungTotal();

// saat dropdown berubah
document.getElementById("jenisDiskon")
.addEventListener("change", hitungTotal);

// saat nominal/persen diketik
document.getElementById("nilaiDiskon")
.addEventListener("input", hitungTotal);
</script>
<script>
function simpanPembayaran(){

    let jenisDiskon =
        document.getElementById("jenisDiskon").value;

    let nilaiDiskon =
        parseFloat(document.getElementById("nilaiDiskon").value) || 0;

    let diskon = 0;

    if(jenisDiskon === "persen"){
        diskon = subtotal * nilaiDiskon / 100;
    }
    else if(jenisDiskon === "nominal"){
        diskon = nilaiDiskon;
    }

    let total = subtotal + pajak - diskon;

    localStorage.setItem("subtotal", subtotal);
    localStorage.setItem("pajak", pajak);
    localStorage.setItem("diskon", diskon);
    localStorage.setItem("totalBayar", total);

    console.log("subtotal =", localStorage.getItem("subtotal"));
    console.log("pajak =", localStorage.getItem("pajak"));
    console.log("diskon =", localStorage.getItem("diskon"));
    console.log("total =", localStorage.getItem("totalBayar"));

    window.location.href = "bayar.php";
}
</script>
</body>
</html>