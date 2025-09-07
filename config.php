<?php
// Ganti nilai-nilai ini sesuai dengan detail dari penyedia hosting Anda.
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti dengan username database Anda
define('DB_PASSWORD', '');     // Ganti dengan password database Anda
define('DB_NAME', 'syfix_photography');

// Mulai sesi di satu tempat terpusat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Buat koneksi
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($mysqli === false){
    die("ERROR: Tidak bisa terhubung ke database. " . $mysqli->connect_error);
}

// Fungsi untuk memeriksa apakah pengguna sudah login
function check_login() {
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        header("location: login.php");
        exit;
    }
}
?>