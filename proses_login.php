<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Gunakan helper execute_query untuk keamanan (Prepared Statement)
$stmt = execute_query($koneksi, "SELECT * FROM users WHERE username=? AND password=? AND status='aktif'", [$username, $password], "ss");
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if($data){
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];

    if($data['role'] == "kasir"){
        header("Location: kasir/dashboard.php");
        exit;
    } else if($data['role'] == "lead" || $data['role'] == "manager"){
        header("Location: lead/kasir.php");
        exit;
    }
}else{

    echo "
    <script>
    alert('Login Gagal');
    window.location='login.php';
    </script>
    ";

}

?>