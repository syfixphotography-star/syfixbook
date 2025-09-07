<?php
require_once "config.php"; // Ini akan memulai sesi
 
$_SESSION = array(); // Kosongkan array sesi
 
session_destroy(); // Hancurkan sesi
 
header("location: login.php");
exit;
?>