<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Giriş</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #333;
        padding: 15px;
    }
    .container {
        background-color: #fff;
        padding: 40px 30px;
        max-width: 400px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgb(0 0 0 / 0.15);
        text-align: center;
    }
    h1 {
        margin-bottom: 25px;
        font-weight: 700;
        color: #1a1a1a;
    }
    form.login-form {
        width: 100%;
    }
    .input-group {
        position: relative;
        margin-bottom: 25px;
    }
    .input-group input {
        width: 100%;
        padding: 14px 45px 14px 15px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
        transition: border-color 0.3s ease;
    }
    .input-group input:focus {
        border-color: #4caf50;
        outline: none;
        box-shadow: 0 0 6px #4caf50aa;
    }
    .input-group .icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.3em;
        color: #999;
        user-select: none;
        cursor: pointer;
    }
    button {
        width: 100%;
        padding: 15px 0;
        background-color: #4caf50;
        color: white;
        font-size: 1.15em;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        box-shadow: 0 5px 10px #4caf50cc;
    }
    button:hover {
        background-color: #45a049;
        box-shadow: 0 6px 12px #45a049cc;
    }
    #msg {
        margin-top: 15px;
        min-height: 20px;
        font-weight: 600;
    }
    .link {
        margin-top: 30px;
        font-size: 0.95em;
    }
    .link a {
        color: #4caf50;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    .link a:hover {
        color: #388e3c;
        text-decoration: underline;
    }

    /* Responsive */
    @media(max-width: 440px) {
        .container {
            padding: 30px 20px;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h1>Giriş</h1>
    <form id="loginForm" class="login-form" autocomplete="off" spellcheck="false" novalidate>
        <div class="input-group">
            <input id="username" type="text" placeholder="Kullanıcı Adı" aria-label="Kullanıcı Adı" required>
            <span class="icon" aria-hidden="true">&#128100;</span> <!-- User icon -->
        </div>
        <div class="input-group">
            <input id="password" type="password" placeholder="Şifre" aria-label="Şifre" required>
            <span id="togglePassword" class="icon" title="Şifreyi göster/gizle">&#128065;</span> <!-- Eye icon -->
        </div>
        <button type="submit" aria-live="polite" aria-atomic="true">Giriş</button>
        <div id="msg" role="alert" aria-live="assertive"></div>
    </form>

    <div class="link">
        <a href="register_ui.php">Hesabın Yok Mu? Kayıt Ol</a>
    </div>
</div>

<script>
    // Şifre göster/gizle butonu
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    togglePassword.addEventListener('click', () => {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            togglePassword.textContent = "🙈"; // Gizle simgesi
        } else {
            passwordInput.type = "password";
            togglePassword.textContent = "👁️"; // Göster simgesi
        }
        passwordInput.focus();
    });

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const username = document.getElementById('username').value.trim();
        const password = passwordInput.value.trim();
        const msgDiv = document.getElementById('msg');

        msgDiv.textContent = '';
        msgDiv.style.color = '';

        if (username.length === 0 || password.length === 0) {
            msgDiv.style.color = 'red';
            msgDiv.textContent = "Lütfen kullanıcı adı ve şifre giriniz.";
            return;
        }

        // Giriş yapılıyor mesajı
        msgDiv.style.color = '#4caf50';
        msgDiv.textContent = "Giriş yapılıyor...";

        fetch('login.php', {
            method: 'POST',
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ username, password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                msgDiv.style.color = 'green';
                msgDiv.textContent = data.message;
                setTimeout(() => {
                    window.location = "index.php?username=" + encodeURIComponent(username);
                }, 800);
            } else {
                msgDiv.style.color = 'red';
                msgDiv.textContent = data.message;
            }
        })
        .catch(error => {
            msgDiv.style.color = 'red';
            msgDiv.textContent = "Hata: " + error.toString();
        });
    });
</script>

</body>
</html>
