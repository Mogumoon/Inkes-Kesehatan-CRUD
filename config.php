<?php
$servername = "localhost";
$username = "root";  // Default XAMPP
$password = "";      // Default kosong
$dbname = "klinik_kesehatan";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>