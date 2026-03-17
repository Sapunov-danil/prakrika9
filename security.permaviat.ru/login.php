<?php
	session_start();
	include("./settings/connect_datebase.php");
	include("./settings/jwt.php");

	$userId = -1;
	$role   = -1;
	$token  = '';

	// 1) если пришёл токен в GET-параметре, используем его и сохраняем в cookie для localhost
	if (isset($_GET['token']) && $_GET['token'] !== '') {
		$token = $_GET['token'];
		setcookie('token', $token, time() + 3600, '/');
	}
	// 2) иначе пробуем взять токен из cookie (для последующих переходов по сайту)
	else if (isset($_COOKIE['token'])) {
		$token = $_COOKIE['token'];
	}

	if ($token !== '') {
		$data = jwt_decode($token);
		if ($data) {
			$userId = isset($data['userId']) ? (int)$data['userId'] : -1;
			$role   = isset($data['roll']) ? (int)$data['roll'] : -1;
		}
	}

	if ($userId !== -1) {
		if ($role === 0) {
			header("Location: user.php");
			exit;
		} else if ($role === 1) {
			header("Location: admin.php");
			exit;
		}
 	}
?>
<html>
	<head> 
		<meta charset="utf-8">
		<title> Авторизация </title>
		
		<script src="https://code.jquery.com/jquery-1.8.3.js"></script>
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div class="top-menu">
			<a href=#><img src = "img/logo1.png"/></a>
			<div class="name">
				<a href="index.php">
					<div class="subname">БЗОПАСНОСТЬ  ВЕБ-ПРИЛОЖЕНИЙ</div>
					Пермский авиационный техникум им. А. Д. Швецова
				</a>
			</div>
		</div>
		<div class="space"> </div>
		<div class="main">
			<div class="content">
				<div class = "login">
					<div class="name">Авторизация</div>
					<p style="margin: 10px 0;">Вход выполняется на отдельном домене авторизации (JWT). Нажмите «Войти» — откроется страница входа, после успешного входа вы вернётесь сюда.</p>
					<input type="button" class="button" value="Войти" onclick="window.location.href='http://auth.permaviat.ru/';"/>
					<br><br>
					<a href="regin.php">Регистрация</a>
					<br><a href="recovery.php">Забыли пароль?</a>
				</div>
				
				<div class="footer">
					© КГАПОУ "Авиатехникум", 2020
					<a href=#>Конфиденциальность</a>
					<a href=#>Условия</a>
				</div>
			</div>
		</div>
		
	</body>
</html>