<?php
session_start();
$username = isset($_GET['username']) ? trim($_GET['username']) : '';
if (!$username) {
    header("Location: login_ui.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kitap Listesi - <?=htmlspecialchars($username)?></title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 40px;
    background: #fafafa;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    min-height: 100vh;
}

h1, h2 {
    color: #333;
    text-align: center;
    width: 100%;
}

.container {
    display: flex;
    gap: 40px;
    max-width: 1400px;
    margin-top: 20px;
    justify-content: center;
}

.book-column {
    flex: 1;
    min-width: 600px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: #fff;
    box-shadow: 0 2px 5px rgb(0 0 0 / 0.1);
    padding: 15px;
    list-style: none;
    min-height: 300px;
}

    .book-column h3 {
        text-align: center;
        margin-bottom: 15px;
        color: #555;
    }
    .book-item {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    .book-item:last-child {
        border-bottom: none;
    }
    .book-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .book-info {
        max-width: 70%;
    }
    .book-name {
        font-weight: 600;
        font-size: 1.1em;
        margin-bottom: 4px;
    }
    .book-author {
        font-style: italic;
        color: #666;
        font-size: 0.95em;
    }
    .page-count {
        font-size: 0.9em;
        color: #444;
        white-space: nowrap;
        margin-left: 10px;
    }
    .status {
        margin-top: 8px;
        font-weight: 600;
    }
    .status.read {
        color: #2c7; /* yeşil */
    }
    .status.unread {
        color: #c22; /* kırmızı */
    }
    .button-group {
        margin-top: 10px;
    }
    button {
        padding: 6px 12px;
        margin-right: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 0.9em;
        user-select: none;
        transition: background-color 0.3s ease;
    }
    button.edit {
        background-color: #4caf50;
        color: #fff;
    }
    button.edit:hover {
        background-color: #45a047;
    }
    button.delete {
        background-color: #f44336;
        color: #fff;
    }
    button.delete:hover {
        background-color: #d32f2f;
    }
    #addBookBtn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 15px 20px;
        background: #4caf50;
        color: #fff;
        font-size: 1.1em;
        font-weight: bold;
        border: none;
        border-radius: 50px;
        box-shadow: 0 4px 14px rgb(0 0 0 / 0.5);
        cursor: pointer;
        transition: background 0.3s ease, transform 0.3s ease;
    }
    #addBookBtn:hover {
        background: #45a049;
        transform: translateY(-2px);
    }
</style>
</head>
<body>

<h1>Kitap Listesi</h1>
<h2>Kullanıcı: <?=htmlspecialchars($username)?></h2>

<div class="container">
    <ul id="unreadBooks" class="book-column">
        <h3>Okunmamış Kitaplar</h3>
        <li>Yükleniyor...</li>
    </ul>

    <ul id="readBooks" class="book-column">
        <h3>Okunmuş Kitaplar</h3>
        <li>Yükleniyor...</li>
    </ul>
</div>

<button id="addBookBtn">Kitap Ekle</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const username = "<?= htmlspecialchars($username) ?>";
    const unreadList = document.getElementById('unreadBooks');
    const readList = document.getElementById('readBooks');

    function createBookItem(book) {
        const li = document.createElement('li');
        li.className = 'book-item';
        li.dataset.bookId = book.id; // id'yi dataset'e ekleyelim

        const statusText = (book._status == 1) ? "Okundu" : "Okunmadı";
        const statusClass = (book._status == 1) ? "status read" : "status unread";

        li.innerHTML = `
            <div class="book-header">
                <div class="book-info">
                    <div class="book-name">${book.book_name}</div>
                    <div class="book-author">Yazar: ${book.author}</div>
                </div>
                <div class="page-count">${book.page_of_number} sayfa</div>
            </div>
            <div class="${statusClass}">${statusText}</div>
            <div class="button-group">
                <button class="edit">Düzenle</button>
                <button class="delete">Sil</button>
            </div>
        `;

        // Düzenle butonu
        li.querySelector('button.edit').addEventListener('click', () => {
            window.location.href = `kitap_guncelle_ui.php?id=${encodeURIComponent(book.id)}`;
        });

        // Sil butonu
        li.querySelector('button.delete').addEventListener('click', () => {
            if (confirm(`"${book.book_name}" kitabını silmek istediğinize emin misiniz?`)) {
                // Silme isteği gönder

const formData = new FormData();
formData.append('id', book.id);

fetch('kitap_sil.php', {
    method: 'POST',
    body: formData
})
    .then(res => res.json()) 
    .then(data => {
        if (data.success) {
            alert('Kitap başarıyla silindi.');
            li.remove();

            // Eğer listede kitap kalmadıysa uyarı göster
            checkEmptyLists();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(err => {
        alert('Silme isteği sırasında hata oluştu: ' + err.message);
    });

            }
        });

        return li;
    }

    function checkEmptyLists() {
        if (unreadList.querySelectorAll('.book-item').length === 0) {
            unreadList.innerHTML = '<h3>Okunmamış Kitaplar</h3><li>Okunmamış kitap bulunmadı.</li>';
        }
        if (readList.querySelectorAll('.book-item').length === 0) {
            readList.innerHTML = '<h3>Okunmuş Kitaplar</h3><li>Okunmuş kitap bulunmadı.</li>';
        }
    }

    fetch(`kitap_listele.php?username=${encodeURIComponent(username)}`)
        .then(res => res.json()) 
        .then(data => {
            if (!data.success) {
                unreadList.innerHTML = `<li style="color:red;">${data.message}</li>`;
                readList.innerHTML = '';
                return;
            }

            if (data.books.length === 0) {
                unreadList.innerHTML = "<h3>Okunmamış Kitaplar</h3><li>Okunmamış kitap bulunmadı.</li>";
                readList.innerHTML = "<h3>Okunmuş Kitaplar</h3><li>Okunmuş kitap bulunmadı.</li>";
                return;
            }

            // Listeleri temizle
            unreadList.innerHTML = "<h3>Okunmamış Kitaplar</h3>";
            readList.innerHTML = "<h3>Okunmuş Kitaplar</h3>";

            data.books.forEach(book => {
                const bookItem = createBookItem(book);
                if (book._status == 1) {
                    readList.appendChild(bookItem);
                } else {
                    unreadList.appendChild(bookItem);
                }
            });

            checkEmptyLists();
        })
        .catch(err => {
            unreadList.innerHTML = `<li style="color:red;">Veri yüklenirken hata oluştu: ${err.message}</li>`;
            readList.innerHTML = '';
        });

    document.getElementById('addBookBtn').addEventListener('click', function(){
        window.location = "kitap_ekle_ui.php?username=<?=htmlspecialchars($username)?>";
    });
});
</script>

</body>
</html>
