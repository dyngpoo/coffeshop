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

<title>Dashboard Kasir - Pembayaran</title>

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

/* TWO COLUMN PAYMENT LAYOUT */
.payment-grid {
display: grid;
grid-template-columns: 1fr 1.2fr;
gap: 30px;
max-width: 1000px;
width: 100%;
align-items: start;
}

/* LEFT SIDE: RINGKASAN BOX */
.box-ringkasan {
background-color: #fdf3e7;
border-radius: 25px;
padding: 30px;
box-shadow: 0 2px 10px rgba(0,0,0,0.01);
}

.box-ringkasan h3, .box-pembayaran h3 {
font-size: 24px;
color: #3b2314;
text-transform: uppercase;
font-weight: 700;
margin-bottom: 25px;
letter-spacing: 0.5px;
}

.summary-item {
display: flex;
justify-content: space-between;
margin-bottom: 15px;
font-size: 18px;
color: #3b2314;
}

.summary-item.sub-detail {
font-weight: 500;
}

.summary-item.total-final {
margin-top: 35px;
font-size: 24px;
font-weight: 700;
border-top: null; /* Bersih tanpa garis potong */
}

/* RIGHT SIDE: PEMBAYARAN BOX */
.box-pembayaran {
background-color: #fdf3e7;
border-radius: 25px;
padding: 30px;
box-shadow: 0 2px 10px rgba(0,0,0,0.01);
display: flex;
flex-direction: column;
gap: 20px;
}

.pay-group {
display: flex;
flex-direction: column;
gap: 8px;
}

.pay-group label {
font-size: 16px;
font-weight: 600;
color: #3b2314;
}

.pay-group select {
width: 100%;
height: 45px;
border: 2px solid #6e4a2d;
border-radius: 12px;
padding: 0 15px;
background-color: #e1d3c1;
color: #3b2314;
font-weight: 600;
outline: none;
font-size: 16px;
cursor: pointer;
}

.pay-group input {
width: 100%;
height: 45px;
border: 2px solid #6e4a2d;
border-radius: 12px;
padding: 0 15px;
background-color: #d1d5db; /* Warna abu-abu shadow sesuai gambar */
color: #3b2314;
font-weight: 600;
outline: none;
font-size: 16px;
}

/* READONLY / DISABLED LOOK FOR TEXT FIELDS LIKE IMAGE */
.pay-group input.readonly-field {
background-color: #d8d8d8;
border: 2px solid #6e4a2d;
text-align: left;
}

/* SUBMIT BUTTON */
.btn-proses-bayar {
width: 100%;
background-color: #371c0a;
color: white;
border: none;
padding: 15px;
border-radius: 12px;
font-size: 18px;
font-weight: 700;
text-transform: uppercase;
letter-spacing: 1px;
cursor: pointer;
transition: background-color 0.3s;
margin-top: 15px;
text-align: center;
}

.btn-proses-bayar:hover {
background-color: #522b11;
}

/* RESPONSIVE */
.mobile-btn{
display:none;
font-size:25px;
cursor:pointer;
}

@media(max-width:850px){
.payment-grid {
grid-template-columns: 1fr;
gap: 20px;
}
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
            <a href="hitung_total.php">
                <i class="fa-solid fa-calculator"></i> Hitung Total
            </a>
            <a class="active" href="#">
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
            <h1>Pembayaran</h1>
            
            <form action="simpan_transaksi.php"
      method="POST"
      onsubmit="simpanPembayaran()">
                <div class="payment-grid">
                    
                    <div class="box-ringkasan">
                        <h3>Ringkasan</h3>
                        <div class="summary-item sub-detail">
                            <span>Subtotal</span>
                          <span id="subtotalBayar">Rp 0</span>
                        </div>
                        <div class="summary-item sub-detail">
                            <span>Diskon</span>
                           <span id="diskonBayar">Rp 0</span>
                        </div>
                        <div class="summary-item sub-detail">
                            <span>Pajak</span>
                          <span id="pajakBayar">Rp 0</span>
                        </div>
                        <div class="summary-item total-final">
                            <span>Total</span>
                          <span id="totalBayarRingkasan">Rp 0</span>
                        </div>
                    </div>

                    <div class="box-pembayaran">
                        <h3>Pembayaran</h3>
                        
                        <div class="pay-group">
                            <label>Metode Pembayaran</label>
                            <select name="metode_pembayaran">
                                <option value="tunai">Tunai</option>
                                <option value="qris">QRIS</option>
                                <option value="debit">Debit</option>
                            </select>
                        </div>

                        <div class="pay-group">
                            <label>Dibayar</label>
                            <input type="number"
       name="jumlah_dibayar"
       class="readonly-field"
       id="inputDibayar"
       onkeyup="hitungKembalian()">
                        </div>

                        <div class="pay-group">
                            <label>Kembalian</label>
                            <input type="text" name="kembalian" class="readonly-field" value="Rp. 0" id="inputKembalian" readonly>
                        </div>

                        <button type="submit" class="btn-proses-bayar">Proses Pembayaran</button>
                    </div>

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

// Fungsi tambahan untuk menghitung kembalian dinamis (Opsional)
function hitungKembalian(){

    let total =
        parseInt(localStorage.getItem("totalBayar")) || 0;

    let dibayar =
        parseInt(document.getElementById("inputDibayar").value) || 0;

    let kembalian = dibayar - total;

    if(kembalian < 0){

        document.getElementById("inputKembalian").value =
            "Uang Kurang";

    }else{

        document.getElementById("inputKembalian").value =
            "Rp " + kembalian.toLocaleString("id-ID");
    }
}
    

</script>

<script>

let subtotal =
    parseInt(localStorage.getItem("subtotal")) || 0;

let diskon =
    parseInt(localStorage.getItem("diskon")) || 0;

let pajak =
    parseInt(localStorage.getItem("pajak")) || 0;

let total =
    parseInt(localStorage.getItem("totalBayar")) || 0;

document.getElementById("subtotalBayar").innerHTML =
    "Rp " + subtotal.toLocaleString("id-ID");

document.getElementById("diskonBayar").innerHTML =
    "Rp " + diskon.toLocaleString("id-ID");

document.getElementById("pajakBayar").innerHTML =
    "Rp " + pajak.toLocaleString("id-ID");

document.getElementById("totalBayarRingkasan").innerHTML =
    "Rp " + total.toLocaleString("id-ID");

function hitungKembalian(){

    let dibayar =
        parseInt(document.getElementById("inputDibayar").value) || 0;

    let kembalian = dibayar - total;

    if(kembalian < 0){

        document.getElementById("inputKembalian").value =
            "Uang Kurang";

    }else{

        document.getElementById("inputKembalian").value =
            "Rp " + kembalian.toLocaleString("id-ID");
    }
}

</script>
<script>

console.log("subtotal :", localStorage.getItem("subtotal"));
console.log("pajak :", localStorage.getItem("pajak"));
console.log("diskon :", localStorage.getItem("diskon"));
console.log("total :", localStorage.getItem("totalBayar"));

</script>
<script>

function simpanPembayaran(){

    let subtotal =
        parseInt(localStorage.getItem("subtotal")) || 0;

    let diskon =
        parseInt(localStorage.getItem("diskon")) || 0;

    let pajak =
        parseInt(localStorage.getItem("pajak")) || 0;

    let total =
        parseInt(localStorage.getItem("totalBayar")) || 0;

    let metode =
        document.querySelector(
            '[name="metode_pembayaran"]'
        ).value;

    let dibayar =
        parseInt(
            document.getElementById("inputDibayar").value
        ) || 0;

    let kembalian = dibayar - total;

    let pembayaran = {
        subtotal: subtotal,
        diskon: diskon,
        pajak: pajak,
        total: total,
        metode: metode,
        dibayar: dibayar,
        kembalian: kembalian
    };

    localStorage.setItem(
        "pembayaran",
        JSON.stringify(pembayaran)
    );
}

</script>
</body>
</html>