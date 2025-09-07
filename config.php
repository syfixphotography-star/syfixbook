<?php
// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cek jika variabel dari Railway ada
if (getenv('DATABASE_URL')) {
    // KONEKSI UNTUK ONLINE (RAILWAY)
    $db_url = parse_url(getenv("DATABASE_URL"));

    $db_host = $db_url["host"];
    $db_user = $db_url["user"];
    $db_pass = $db_url["pass"];
    $db_name = substr($db_url["path"], 1);

} else {
    // KONEKSI UNTUK LOKAL (XAMPP)
    $db_host = 'localhost';
    $db_user = 'root'; // Ganti jika username XAMPP Anda berbeda
    $db_pass = '';     // Ganti jika password XAMPP Anda berbeda
    $db_name = 'syfix_photography'; // Ganti dengan nama database lokal Anda
}

// Buat koneksi ke database
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($mysqli->connect_error) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}

// Fungsi untuk memastikan pengguna sudah login
function check_login() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: login.php");
        exit;
    }
}
?>
