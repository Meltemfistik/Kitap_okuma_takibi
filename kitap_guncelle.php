<?php
session_start();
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

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$book_name = isset($_POST['book_name']) ? trim($_POST['book_name']) : '';
$author = isset($_POST['author']) ? trim($_POST['author']) : '';
$page_of_number = isset($_POST['page_of_number']) ? intval($_POST['page_of_number']) : 0;
$_status = isset($_POST['_status']) ? intval($_POST['_status']) : 0;

if ($id <= 0 || empty($book_name) || empty($author) || $page_of_number <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Geçersiz veya eksik parametreler."
    ]);
    http_response_code(400);
    exit;
}

// username değişmeyeceği için güncellenmiyor
$stmt = $conn->prepare("UPDATE kt_books SET book_name = ?, author = ?, page_of_number = ?, _status = ? WHERE id = ?");
$stmt->bind_param("ssiii", $book_name, $author, $page_of_number, $_status, $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Kitap başarıyla güncellendi."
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
