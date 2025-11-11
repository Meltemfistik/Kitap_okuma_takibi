<?php
session_start();
header("Content-Type: application/json");

include "baglanti.php";

// Gelen ham veriyi oku
$rawData = file_get_contents("php://input");

 // JSON verisini dizi olarak ayrıştır
$data = json_decode($rawData, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Geçersiz veri formatı."]);
    exit;
}

// Gelen verileri al ve temizle
$baslik = trim($data["book_name"] ?? '');
$yazar = trim($data["author"] ?? '');
$sayfa_sayisi = isset($data["page_of_number"]) ? intval($data["page_of_number"]) : 0;
$durum = isset($data["_status"]) ? intval($data["_status"]) : -1;
$username = trim($data["username"] ?? '');

// Zorunlu alan kontrolü
if (
    $baslik == '' ||
    $yazar == '' ||
    $sayfa_sayisi <= 0 ||
    !in_array($durum, [0, 1], true) ||
    $username == '' 
) {
    echo json_encode(["success" => false, "message" => "Eksik veya hatalı veri."]);
    exit;
}

// SQL sorgusu, username de ekleniyor
$stmt = $conn->prepare("INSERT INTO kt_books (book_name, author, page_of_number, _status, username) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssiis", $baslik, $yazar, $sayfa_sayisi, $durum, $username);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Kitap başarıyla eklendi."]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
