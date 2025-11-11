<?php
$servername = "213.142.131.132";
$username = "mobil_program2025";
$password = "MBprogram2025*";
$dbname = "mobilprogramlama";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Bağlantı Hatası: " . $conn->connect_error);
}
?>
