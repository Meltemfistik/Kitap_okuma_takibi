<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login_ui.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Geçersiz kitap ID'si.";
    exit;
}

$bookId = intval($_GET['id']);

include "baglanti.php";

$stmt = $conn->prepare("SELECT * FROM kt_books WHERE id = ?");
$stmt->bind_param("i", $bookId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Kitap bulunamadı.";
    exit;
}

$book = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<title>Kitap Güncelle</title>
<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 100vh;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #333;
    padding: 20px;
}
.container {
    text-align: center;
    width: 100%;
    max-width: 900px;
}
h1, h3 {
    margin-bottom: 25px;
    color: #333;
}
form {
    background: #fff;
    padding: 40px;
    border-radius: 10px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-align: left;
}
label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    font-size: 1rem;
}
input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 25px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}
input:focus, select:focus {
    border-color: #4caf50;
    outline: none;
}
button {
    width: 100%;
    padding: 14px;
    background-color: #4caf50;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}
button:hover {
    background-color: #45a049;
}
#msg {
    margin-top: 20px;
    font-size: 1rem;
}
</style>
</head>
<body>

<div class="container">
    <h1>Kitap Güncelle</h1>
    <h3>Kullanıcı: <?=htmlspecialchars($_SESSION['username'])?></h3>

    <form id="updateBookForm">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">

        <label for="book_name">Kitap Adı:</label>
        <input type="text" id="book_name" name="book_name" required value="<?= htmlspecialchars($book['book_name']) ?>">

        <label for="author">Yazar:</label>
        <input type="text" id="author" name="author" required value="<?= htmlspecialchars($book['author']) ?>">

        <label for="page_of_number">Sayfa Sayısı:</label>
        <input type="number" id="page_of_number" name="page_of_number" min="1" required value="<?= htmlspecialchars($book['page_of_number']) ?>">

        <label for="_status">Durum:</label>
        <select id="_status" name="_status">
            <option value="0" <?= $book['_status'] == 0 ? 'selected' : '' ?>>Okunmadı</option>
            <option value="1" <?= $book['_status'] == 1 ? 'selected' : '' ?>>Okundu</option>
        </select>

        <button type="submit">Güncelle</button>
        <div id="msg"></div>
    </form>
</div>

<script>
document.getElementById('updateBookForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch('kitap_guncelle.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const msgDiv = document.getElementById('msg');
        if (data.success) {
            msgDiv.style.color = 'green';
            msgDiv.textContent = data.message;
            window.location = "index.php?username=" + "<?=htmlspecialchars($_SESSION['username'])?>";
        } else {
            msgDiv.style.color = 'red';
            msgDiv.textContent = data.message;
        }
    })
    .catch(err => {
        const msgDiv = document.getElementById('msg');
        msgDiv.style.color = 'red';
        msgDiv.textContent = "Bir hata oluştu: " + err;
    });
});
</script>

</body>
</html>
