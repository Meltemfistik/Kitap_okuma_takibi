<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Sadece POST metodu destekleniyor."
    ]);
    http_response_code(405);
    exit;
}

include "baglanti.php";

// POST ile gönderilen id parametresi
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Geçersiz id."
    ]);
    http_response_code(400);
    exit;
}

$stmt = $conn->prepare("DELETE FROM kt_books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Kitap silindi."
    ]);
    http_response_code(200);
} else {
    echo json_encode([
        "success" => false,
        "message" => $stmt->error
    ]);
    http_response_code(500);
}

$stmt->close();
$conn->close();
?>
