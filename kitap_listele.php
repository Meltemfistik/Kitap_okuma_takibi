<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");  // İstersen domain kısıtlayabilirsin

include "baglanti.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["success" => false, "message" => "Sadece GET metodu destekleniyor."]);
    exit;
}

$username = isset($_GET['username']) ? $conn->real_escape_string($_GET['username']) : '';

if (empty($username)) {
    http_response_code(400); // Bad Request
    echo json_encode(["success" => false, "message" => "Username parametresi eksik."]);
    exit;
}

$sql = "SELECT * FROM kt_books WHERE username = '$username'";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["success" => false, "message" => "Veritabanı hatası: " . $conn->error]);
    exit;
}

$kitaplar = [];

while($row = $result->fetch_assoc()) {
    $kitaplar[] = $row;
}

http_response_code(200); // OK
echo json_encode(["success" => true, "books" => $kitaplar]);

$conn->close();
?>
