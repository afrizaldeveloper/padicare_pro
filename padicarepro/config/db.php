<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "padicare_pro";

// Melakukan Koneksi
$db = mysqli_connect($host, $user, $pass, $db_name);

// Cek Koneksi
if (!$db) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Memulai Session Global (Untuk Login Admin & Notifikasi)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi Pengaman Input (Sanitasi)
 * Gunakan fungsi ini setiap kali menerima input dari Form $_POST
 */
function input($data) {
    global $db;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($db, $data);
}
?>