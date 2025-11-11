<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'baglanti.php';
setlocale(LC_ALL, 'tr_TR.UTF-8');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $json = file_get_contents('php://input');

    $data = json_decode($json, true);

    if (empty($data['username']) || empty($data['password'])) {
        echo json_encode([
            "success" => false,
            "message" => "Kullanıcı adı ve şifre gereklidir"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $username = $conn->real_escape_string($data['username']);
    $password = password_hash($data['password'], PASSWORD_BCRYPT);

    try {
        // Kullanıcı adı kontrolü
        $checkSql = "SELECT * FROM kt_users WHERE username = '$username'";
        $checkResult = $conn->query($checkSql);

        if ($checkResult->num_rows > 0) {
            echo json_encode([
                "success" => false,
                "message" => "Bu kullanıcı adı zaten alınmış"
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Yeni kullanıcı kaydı
        $insertSql = "INSERT INTO kt_users (username, password) VALUES ('$username', '$password')";

        if ($conn->query($insertSql)) {
            echo json_encode([
                "success" => true,
                "message" => "Kullanıcı başarıyla kaydedildi"
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Kayıt işlemi başarısız: " . $conn->error
            ], JSON_UNESCAPED_UNICODE);
        }
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "message" => "Hata oluştu: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Geçersiz istek"
    ], JSON_UNESCAPED_UNICODE);
}

$conn->close();
?>
