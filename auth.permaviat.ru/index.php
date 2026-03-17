<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>auth.permaviat.ru – Авторизация (JWT)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 40px 0;
        }
        .container {
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            padding: 24px 28px 32px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            font-size: 22px;
            margin: 0 0 16px;
            text-align: center;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 12px;
            font-size: 14px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            margin-top: 4px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
            box-sizing: border-box;
        }
        button {
            margin-top: 18px;
            width: 100%;
            padding: 10px 0;
            background: #3498db;
            border: none;
            border-radius: 4px;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
        }
        button:disabled {
            opacity: 0.6;
            cursor: default;
        }
        .status {
            margin-top: 12px;
            font-size: 13px;
            min-height: 18px;
        }
        .status_ok {
            color: #27ae60;
        }
        .status_error {
            color: #c0392b;
        }
        .token-block {
            margin-top: 14px;
            font-size: 11px;
            word-break: break-all;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 4px;
            border: 1px dashed #ccc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Авторизация (JWT)</h1>
        <label>
            Логин
            <input type="text" name="login">
        </label>
        <label>
            Пароль
            <input type="password" name="password">
        </label>
        <button type="button" onclick="login()">Войти</button>
        <div class="status" id="status"></div>
        
    </div>

    <script>
        function login() {
            const btn = document.querySelector('button');
            const status = document.getElementById('status');
            const tokenBlock = null; // блок для показа токена больше не используем

            const login = document.querySelector('input[name="login"]').value;
            const password = document.querySelector('input[name="password"]').value;

            status.textContent = '';
            status.className = 'status';

            if (!login || !password) {
                status.textContent = 'Введите логин и пароль';
                status.classList.add('status_error');
                return;
            }

            btn.disabled = true;
            status.textContent = 'Отправка запроса...';

            const formData = new FormData();
            formData.append('login', login);
            formData.append('password', password);

            fetch('login.php', {
                method: 'POST',
                body: formData
            })
                .then(r => r.json())
                .then(data => {
                    btn.disabled = false;
                    if (data.status === 'ok') {
                        status.textContent = 'Успешная авторизация. Перенаправление на сайт...';
                        status.classList.add('status_ok');
                        setTimeout(function() {
                            window.location.href = 'http://localhost/pr9/security.permaviat.ru/login.php?token=' + encodeURIComponent(data.token);
                        }, 800);
                    } else {
                        status.textContent = data.message || 'Ошибка авторизации';
                        status.classList.add('status_error');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    status.textContent = 'Сетевая ошибка';
                    status.classList.add('status_error');
                });
        }
    </script>
</body>
</html>