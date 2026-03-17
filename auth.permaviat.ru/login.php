<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/jwt.php';

header('Content-Type: application/json; charset=utf-8');

// CORS: разрешаем запросы с localhost и security.permaviat.ru
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
$allowed = array('http://localhost', 'http://security.permaviat.ru');
if (in_array($origin, $allowed)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
}
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array('status' => 'error', 'message' => 'Method not allowed'));
    exit;
}

$login    = isset($_POST['login']) ? $_POST['login'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($login === '' || $password === '') {
    $rawBody = file_get_contents('php://input');
    if ($rawBody) {
        $parsed = array();
        parse_str($rawBody, $parsed);
        if ($login === '' && isset($parsed['login'])) $login = $parsed['login'];
        if ($password === '' && isset($parsed['password'])) $password = $parsed['password'];
    }
}

if ($login === '' || $password === '') {
    http_response_code(400);
    echo json_encode(array('status' => 'error', 'message' => 'Empty login or password'));
    exit;
}

$stmt = $mysqli->prepare('SELECT id, roll FROM users WHERE login = ? AND password = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo json_encode(array('status' => 'error', 'message' => 'Database error'));
    exit;
}
$stmt->bind_param('ss', $login, $password);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(401);
    echo json_encode(array('status' => 'error', 'message' => 'Invalid credentials'));
    exit;
}

$payload = array(
    'userId' => (int)$user['id'],
    'roll'   => (int)$user['roll'],
    'exp'    => time() + 3600,
    'iss'    => 'auth.permaviat.ru',
);
$token = jwt_encode($payload);

setcookie('token', $token, time() + 3600, '/', '.permaviat.ru', false, true);

echo json_encode(array('status' => 'ok', 'token' => $token));