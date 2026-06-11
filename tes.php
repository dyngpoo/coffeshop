<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "coffeshop"
);

if($conn){
    echo "<h2 style='color:green'>Koneksi Database Berhasil</h2>";
}else{
    echo "<h2 style='color:red'>Koneksi Database Gagal</h2>";
    echo mysqli_connect_error();
}

?>