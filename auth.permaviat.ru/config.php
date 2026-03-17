<?php
// Подключение к БД (та же, что и у тестируемого сайта)
$mysqli = new mysqli('127.0.0.1', 'root', '', 'security');

if ($mysqli->connect_errno) {
    http_response_code(500);
    echo 'Database connection error';
    exit;
}

// Секретный ключ для подписи JWT (должен совпадать с security.permaviat.ru)
define('JWT_SECRET', 'SecretKey123');