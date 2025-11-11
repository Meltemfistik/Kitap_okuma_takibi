<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login_ui.php");
    exit;
}

$username = $_SESSION['username']; // Oturumdan geliyor
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kitap Ekle</title>
<style>
* {
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f5f5f5;
    color: #333;
    padding: 20px;
}
.container {
    text-align: center;
    width: 100%;
    max-width: 800px;
}
h1, h2 {
    margin-bottom: 20px;
    color: #444;
}
form {
    background: #fff;
    padding: 30px 40px;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 0 auto;
    text-align: left;
}
form label {
    display: block;
    margin-bottom: 12px;
    font-size: 1em;
    color: #444;
}
form input, form select {
    width: 100%;
    padding: 10px;
    margin-bottom: 25px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 1em;
}
form button {
    display: block;
    width: 100%; 
    padding: 14px 28px;
    font-size: 1.1em;
    font-weight: bold;
    background-color: #4caf50;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form button:hover {
    background-color: #45a049;
}


</style>
</head>
<body>

<div class="container">
    <h1>Kitap Ekle</h1>
    <h2>Kullanıcı: <?=htmlspecialchars($username)?></h2>

    <form id="addBookForm">
        <label>Kitap Adı:
            <input type="text" name="book_name" required>
        </label>

        <label>Yazar:
            <input type="text" name="author" required>
        </label>

        <label>Sayfa Sayısı:
            <input type="number" name="page_of_number" min="1" required>
        </label>

        <label>Durum:
            <select name="_status">
                <option value="0">Okunmadı</option>
                <option value="1">Okundu</option>
            </select>
        </label>

        <button type="submit">Ekle</button>
    </form>
</div>

<script>
    document.getElementById('addBookForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;

        const data = {
            book_name: form.book_name.value.trim(), 
            author: form.author.value.trim(), 
            page_of_number: parseInt(form.page_of_number.value), 
            _status: parseInt(form._status.value), 
            username: "<?=htmlspecialchars($username)?>" // Oturumdan geliyor
        };

        fetch('kitap_ekle.php', {
            method: 'POST',
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        })
        .then((res) => res.json()) 
        .then((res) => {
            if (res.success) {
                alert("Kitap başarıyla eklendi!");
                window.location = "index.php?username=" +"<?=htmlspecialchars($username)?>";
            } else {
                alert("Hata: " + res.message);
            }
        })
        .catch((err) => {
            alert("İstek hatasında hata oluştu: " + err);
        });
    });
</script>

</body>
</html>
