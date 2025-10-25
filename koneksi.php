<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "sanrio_db"; 
$koneksi = new mysqli($server, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
