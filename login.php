<?php
session_start();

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

    try {
        $sql = "SELECT * FROM kt_users WHERE username = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($data['password'], $user['password'])) {
                // Sadece kullanıcı adını sessionda tut
                $_SESSION['username'] = $user['username'];

                echo json_encode([
                    "success" => true,
                    "message" => "Giriş başarılı",
                    "kullanici" => [
                        "username" => $user['username']
                    ]
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Hatalı şifre"
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Kullanıcı bulunamadı"
            ], JSON_UNESCAPED_UNICODE);
        }
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "message" => "Giriş işlemi sırasında hata: " . $e->getMessage()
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
