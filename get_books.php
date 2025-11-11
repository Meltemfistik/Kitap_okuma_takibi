<?php
// Hata gösterimini aç (geliştirme sürecinde faydalı)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Yanıtın JSON olduğunu tarayıcıya bildir
header('Content-Type: application/json');

// Veritabanı bağlantısı (hocanın verdiği bilgilerle)
$conn = new mysqli("213.142.131.132", "mobil_program2025", "MBprogram2025*", "mobilprogramlama");

// Bağlantı hatası varsa JSON olarak göster
if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "error" => "Veritabanı bağlantı hatası: " . $conn->connect_error
    ]));
}

// Kitapları veritabanından al
$sql = "SELECT * FROM books";
$result = $conn->query($sql);

// Sonuçları diziye aktar
$data = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// JSON çıktısı ver
echo json_encode($data);
?>
