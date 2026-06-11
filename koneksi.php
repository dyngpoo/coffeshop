<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffeshop"; // Sesuaikan dengan nama database Anda

// PASTIKAN namanya $koneksi, bukan $conn atau $kon
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi helper untuk prepared statements
function execute_query($koneksi, $sql, $params = [], $types = "") {
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt === false) { // Periksa jika prepare gagal
        error_log("Prepared statement failed: " . mysqli_error($koneksi));
        return false;
    }

    if (!empty($params)) {
        // Jika $types kosong, coba tebak tipe data
        if (empty($types)) {
            $types_arr = [];
            foreach ($params as $param) {
                if (is_int($param)) $types .= 'i';
                elseif (is_float($param)) $types .= 'd';
                elseif (is_string($param)) $types .= 's';
                elseif (is_null($param)) $types .= 's'; // Treat NULL as string for binding
                else $types .= 'b'; // blob (fallback)
            }
        }
        // Pastikan jumlah tipe data sesuai dengan jumlah parameter
        if (strlen($types) !== count($params)) {
            error_log("Type string length does not match parameter count for query: " . $sql);
            return false;
        }
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    $success = mysqli_stmt_execute($stmt);
    if (!$success) error_log("Statement execution failed: " . mysqli_stmt_error($stmt));
    return $stmt;
}
?>